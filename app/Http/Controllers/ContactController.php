<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use App\Mail\ContactConfirmation;
use App\Mail\ContactNotification;
use App\Mail\ContactReplyMail;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Homepage "Talk to an OTA Expert" form: build subject/message from its fields.
        if ($request->input('form') === 'consultation') {
            $consult = Validator::make($request->all(), [
                'country'       => 'required|string|max:100',
                'business_type' => 'required|string|max:100',
                'package'       => 'required|string|max:100',
            ]);
            if ($consult->fails()) {
                return response()->json(['success' => false, 'errors' => $consult->errors()], 422);
            }
            $request->merge([
                'service' => $request->input('package'),
                'subject' => 'Consultation request — ' . $request->input('package'),
                'message' => "Country: {$request->input('country')}\n"
                           . "Business type: {$request->input('business_type')}\n"
                           . "Interested package: {$request->input('package')}",
            ]);
        }

        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'service' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Store contact in database
            $contact = Contact::create([
                'name' => $request->name,
                'email' => $request->email,
                'service' => $request->service,
                'subject' => $request->subject,
                'message' => $request->message,
                'status' => 'new'
            ]);

            Log::info('Contact saved successfully', ['contact_id' => $contact->id]);

            // Test email configuration first
            $emailsSent = 0;
            $errors = [];

            // Send confirmation email to the user
            try {
                Mail::to($request->email)->send(new ContactConfirmation($contact));
                $emailsSent++;
                Log::info('Confirmation email sent successfully', ['to' => $request->email]);
            } catch (\Exception $e) {
                $errors[] = 'Confirmation email failed: ' . $e->getMessage();
                Log::error('Confirmation email failed', [
                    'to' => $request->email,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            // Send notification email to admin
            try {
                Mail::to(config('mail.contact_notification') ?: config('mail.from.address'))->send(new ContactNotification($contact));
                $emailsSent++;
                Log::info('Notification email sent successfully', ['to' => config('mail.contact_notification') ?: config('mail.from.address')]);
            } catch (\Exception $e) {
                $errors[] = 'Admin notification failed: ' . $e->getMessage();
                Log::error('Admin notification email failed', [
                    'to' => config('mail.contact_notification') ?: config('mail.from.address'),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            // Return response based on email results
            if ($emailsSent > 0) {
                $message = 'Thank you for your message! We will contact you shortly.';
                if (count($errors) > 0) {
                    $message .= ' (Some email notifications may have failed)';
                    Log::warning('Partial email failure', ['errors' => $errors]);
                }
                
                return response()->json([
                    'success' => true,
                    'lead_id' => $contact->id,
                    'message' => $message,
                    'emails_sent' => $emailsSent,
                    'debug_info' => config('app.debug') ? $errors : null
                ]);
            } else {
                // No emails sent but contact saved
                Log::error('All emails failed to send', ['errors' => $errors]);
                
                return response()->json([
                    'success' => true, // Contact was saved
                    'lead_id' => $contact->id,
                    'message' => 'Your message has been saved. However, there was an issue with email notifications. We will still receive and respond to your message.',
                    'emails_sent' => 0,
                    'debug_info' => config('app.debug') ? $errors : null
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Contact form submission failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['_token'])
            ]);

            return response()->json([
                'success' => false,
                'message' => 'There was an error processing your message. Please try again.',
                'debug_info' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    // Add this method to test email configuration
    public function testEmail()
    {
        try {
            Mail::raw('This is a test email from Laravel using Resend.', function ($message) {
                $message->to(config('mail.contact_notification') ?: config('mail.from.address'))
                        ->subject('Test Email - Laravel Resend Integration');
            });

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test email failed: ' . $e->getMessage()
            ], 500);
        }
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  ADMIN — Contact Messages (routes in routes/web.php, middleware auth + admin)
    // ═════════════════════════════════════════════════════════════════════════

    /** Options the website contact form offers (resources/views/pages/contact.blade.php). */
    private const FORM_SERVICES = ['Pricing & Packages', 'Live Demo Request', 'Technical Support', 'Partnership / Reseller', 'General Inquiry'];
    private const DATE_RANGES = ['today' => 'Today', '7d' => 'Last 7 days', '30d' => 'Last 30 days', 'this_month' => 'This month', 'last_month' => 'Last month', 'custom' => 'Custom range'];
    private const PER_PAGE = [10, 25, 50, 100];

    /**
     * Display all contact messages (Admin only)
     */
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $perPage = in_array((int) $request->get('per_page'), self::PER_PAGE, true) ? (int) $request->get('per_page') : 25;

        $contacts = $this->filteredQuery($filters)
            ->select(['id', 'name', 'email', 'service', 'subject', 'status', 'priority', 'replied_at', 'archived_at', 'created_at'])
            ->selectRaw('LEFT(message, 160) as preview')      // never the full body in the list
            ->withCount('replies')
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.contacts.index', [
            'contacts'   => $contacts,
            'stats'      => $this->stats(),
            'filters'    => $filters,
            'services'   => $this->serviceOptions(),
            'dateRanges' => self::DATE_RANGES,
            'perPage'    => $perPage,
            'perPageOptions' => self::PER_PAGE,
        ]);
    }

    /**
     * Show a specific contact message (Admin only).
     * JSON for the list's detail drawer; the full page view is kept for direct links.
     */
    public function show(Request $request, Contact $contact)
    {
        if ($contact->status === 'new') {
            $contact->markAsRead();   // viewing a replied message no longer resets it to "read"
        }

        if ($request->wantsJson()) {
            $contact->load(['replies.user:id,first_name,last_name']);
            return response()->json(['contact' => $this->detailPayload($contact)]);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    /**
     * Update contact status (Admin only)
     */
    public function updateStatus(Request $request, Contact $contact)
    {
        $request->validate([
            'status' => 'required|in:new,read,replied'
        ]);

        $contact->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!'
        ]);
    }

    /** PATCH priority / internal notes / archived flag from the drawer. */
    public function updateMeta(Request $request, Contact $contact)
    {
        $data = $request->validate([
            'priority'    => ['sometimes', Rule::in(array_keys(Contact::PRIORITIES))],
            'admin_notes' => 'sometimes|nullable|string|max:5000',
            'archived'    => 'sometimes|boolean',
        ]);

        if (array_key_exists('archived', $data)) {
            $contact->archived_at = $data['archived'] ? ($contact->archived_at ?? now()) : null;
            unset($data['archived']);
        }
        $contact->fill($data)->save();

        return response()->json([
            'success' => true,
            'message' => 'Saved.',
            'contact' => $this->detailPayload($contact->load('replies.user:id,first_name,last_name')),
        ]);
    }

    /** Send a reply through the site's mail setup, record it, then mark the message replied. */
    public function reply(Request $request, Contact $contact)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:200',
            'body'    => 'required|string|min:2|max:10000',
        ]);

        // Same text twice within two minutes (double click, resubmit) is refused.
        $lock = 'contact-reply:' . $contact->id . ':' . sha1(trim($data['body']));
        if (! Cache::add($lock, 1, 120)) {
            return response()->json(['success' => false, 'message' => 'This reply was just sent — wait a moment before sending the same text again.'], 429);
        }

        $senderEmail = Setting::getValue('sender_email', 'email') ?: config('mail.from.address');
        $senderName  = Setting::getValue('sender_name', 'email') ?: config('mail.from.name');
        if ($key = Setting::getValue('resend_api_key', 'email')) {
            config(['services.resend.key' => $key, 'resend.api_key' => $key]);
        }

        try {
            Mail::to($contact->email)->send(new ContactReplyMail($contact, $data['subject'], $data['body'], $senderEmail, $senderName));
        } catch (\Throwable $e) {
            Cache::forget($lock);
            Log::error('Contact reply failed', ['contact_id' => $contact->id, 'error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'The email could not be sent. Check Email Settings and try again.'], 502);
        }

        DB::transaction(function () use ($contact, $data) {
            $contact->replies()->create([
                'user_id'  => auth()->id(),
                'to_email' => $contact->email,
                'subject'  => $data['subject'],
                'body'     => $data['body'],
            ]);
            $contact->forceFill([
                'status'     => 'replied',
                'replied_at' => $contact->replied_at ?? now(),
            ])->save();
        });

        return response()->json([
            'success' => true,
            'message' => 'Reply sent to ' . $contact->email . '.',
            'contact' => $this->detailPayload($contact->load('replies.user:id,first_name,last_name')),
        ]);
    }

    /**
     * Delete a contact message (Admin only)
     */
    public function destroy(Contact $contact)
    {
        try {
            $contact->delete();

            return response()->json([
                'success' => true,
                'message' => 'Contact deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting contact. Please try again.'
            ], 500);
        }
    }

    /**
     * Bulk update contact status (Admin only)
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'contact_ids' => 'required|array|max:500',
            'contact_ids.*' => 'integer|exists:contacts,id',
            'status' => 'required|in:new,read,replied'
        ]);

        try {
            $updatedCount = Contact::whereIn('id', $request->contact_ids)
                ->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => "Updated {$updatedCount} message(s) to " . (Contact::STATUSES[$request->status] ?? $request->status) . '.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating contacts. Please try again.'
            ], 500);
        }
    }

    /** Bulk archive / restore. */
    public function bulkArchive(Request $request)
    {
        $data = $request->validate([
            'contact_ids'   => 'required|array|max:500',
            'contact_ids.*' => 'integer|exists:contacts,id',
            'archive'       => 'required|boolean',
        ]);

        $count = $data['archive']
            ? Contact::whereIn('id', $data['contact_ids'])->whereNull('archived_at')->update(['archived_at' => now()])
            : Contact::whereIn('id', $data['contact_ids'])->whereNotNull('archived_at')->update(['archived_at' => null]);

        return response()->json([
            'success' => true,
            'message' => ($data['archive'] ? 'Archived ' : 'Restored ') . $count . ' message(s).',
        ]);
    }

    /**
     * Bulk delete contacts (Admin only)
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'contact_ids' => 'required|array|max:500',
            'contact_ids.*' => 'integer|exists:contacts,id'
        ]);

        try {
            $deletedCount = Contact::whereIn('id', $request->contact_ids)->delete();

            return response()->json([
                'success' => true,
                'message' => "Deleted {$deletedCount} message(s)."
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting contacts. Please try again.'
            ], 500);
        }
    }

    /** GET export?format=csv|pdf — the current filters, list fields only (no message bodies). */
    public function export(Request $request)
    {
        $format = $request->get('format') === 'pdf' ? 'pdf' : 'csv';
        $filters = $this->filters($request);
        $query = $this->filteredQuery($filters)
            ->orderByDesc('created_at')
            ->select(['id', 'name', 'email', 'service', 'subject', 'status', 'priority', 'archived_at', 'replied_at', 'created_at']);
        $file = 'contact-messages-' . now()->format('Y-m-d');

        if ($format === 'pdf') {
            $rows = $query->limit(1000)->get();
            return Pdf::loadView('admin.contacts.export-pdf', ['rows' => $rows, 'filters' => $filters])
                ->setPaper('a4', 'landscape')
                ->download($file . '.pdf');
        }

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows names correctly
            fputcsv($out, ['Sender Name', 'Email', 'Service', 'Subject', 'Status', 'Priority', 'Received', 'First Reply', 'Archived']);
            $query->chunk(500, function ($chunk) use ($out) {
                foreach ($chunk as $c) {
                    fputcsv($out, array_map([$this, 'csvSafe'], [
                        $c->name, $c->email, $c->service, $c->subject,
                        Contact::STATUSES[$c->status] ?? $c->status,
                        Contact::PRIORITIES[$c->priority] ?? $c->priority,
                        $c->created_at?->format('Y-m-d H:i'),
                        $c->replied_at?->format('Y-m-d H:i'),
                        $c->archived_at ? 'Yes' : 'No',
                    ]));
                }
            });
            fclose($out);
        }, $file . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ── helpers ──────────────────────────────────────────────────────────────

    /** Stop spreadsheet formula injection ("=HYPERLINK(...)" typed into the contact form). */
    private function csvSafe($value): string
    {
        $value = (string) $value;
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    private function filters(Request $request): array
    {
        $f = [
            'search'   => trim((string) $request->get('search', '')),
            'status'   => in_array($request->get('status'), ['new', 'read', 'replied', 'archived'], true) ? $request->get('status') : '',
            'service'  => trim((string) $request->get('service', '')),
            'priority' => array_key_exists((string) $request->get('priority'), Contact::PRIORITIES) ? $request->get('priority') : '',
            'date'     => array_key_exists((string) $request->get('date'), self::DATE_RANGES) ? $request->get('date') : '',
            'from'     => null,
            'to'       => null,
        ];
        if ($f['date'] === 'custom') {
            try {
                $f['from'] = $request->filled('from') ? Carbon::parse($request->get('from'))->toDateString() : null;
                $f['to']   = $request->filled('to') ? Carbon::parse($request->get('to'))->toDateString() : null;
            } catch (\Throwable $e) {
                $f['from'] = $f['to'] = null;
            }
        }
        return $f;
    }

    private function filteredQuery(array $f)
    {
        $q = Contact::query();

        $f['status'] === 'archived' ? $q->archived() : $q->active();
        if (in_array($f['status'], ['new', 'read', 'replied'], true)) {
            $q->where('status', $f['status']);
        }
        if ($f['search'] !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $f['search']) . '%';
            $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
                ->orWhere('subject', 'like', $like)->orWhere('message', 'like', $like));
        }
        if ($f['service'] !== '') {
            $q->where('service', $f['service']);
        }
        if ($f['priority'] !== '') {
            $q->where('priority', $f['priority']);
        }
        $now = now();
        match ($f['date']) {
            'today'      => $q->where('created_at', '>=', $now->copy()->startOfDay()),
            '7d'         => $q->where('created_at', '>=', $now->copy()->subDays(7)),
            '30d'        => $q->where('created_at', '>=', $now->copy()->subDays(30)),
            'this_month' => $q->where('created_at', '>=', $now->copy()->startOfMonth()),
            'last_month' => $q->whereBetween('created_at', [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()]),
            'custom'     => $q->when($f['from'], fn ($w) => $w->whereDate('created_at', '>=', $f['from']))
                              ->when($f['to'], fn ($w) => $w->whereDate('created_at', '<=', $f['to'])),
            default      => null,
        };

        return $q;
    }

    /** Page-wide figures (not affected by the filters). */
    private function stats(): array
    {
        $now = now();
        $total = Contact::count();
        $thisMonth = Contact::where('created_at', '>=', $now->copy()->startOfMonth())->count();
        $lastMonth = Contact::whereBetween('created_at', [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()])->count();
        $replied = Contact::where('status', 'replied')->count();
        $avgMinutes = Contact::whereNotNull('replied_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, replied_at)) as m')->value('m');

        return [
            'total'        => $total,
            'this_month'   => $thisMonth,
            'growth'       => $lastMonth > 0 ? round(($thisMonth - $lastMonth) / $lastMonth * 100, 1) : null,
            'new'          => Contact::active()->where('status', 'new')->count(),
            'urgent_new'   => Contact::active()->where('status', 'new')->whereIn('priority', ['high', 'urgent'])->count(),
            'replied'      => $replied,
            'reply_rate'   => $total ? round($replied / $total * 100, 1) : null,
            'avg_response' => $avgMinutes !== null ? $this->humanMinutes((float) $avgMinutes) : null,
            'timed_replies'=> Contact::whereNotNull('replied_at')->count(),
            'archived'     => Contact::archived()->count(),
        ];
    }

    private function humanMinutes(float $m): string
    {
        if ($m < 60) return max(1, (int) round($m)) . 'm';
        if ($m < 60 * 48) return round($m / 60, 1) . 'h';
        return round($m / 1440, 1) . 'd';
    }

    /** Services seen in messages + the ones the website form offers. */
    private function serviceOptions(): array
    {
        $fromDb = Contact::whereNotNull('service')->where('service', '!=', '')->distinct()->orderBy('service')->pluck('service')->all();
        return array_values(array_unique(array_merge(self::FORM_SERVICES, $fromDb)));
    }

    private function detailPayload(Contact $c): array
    {
        return [
            'id'          => $c->id,
            'name'        => $c->name,
            'initials'    => $c->initials,
            'email'       => $c->email,
            'service'     => $c->service,
            'subject'     => $c->subject,
            'message'     => $c->message,         // rendered with textContent in the drawer (no HTML)
            'status'      => $c->status,
            'status_label'=> Contact::STATUSES[$c->status] ?? $c->status,
            'priority'    => $c->priority ?? 'normal',
            'archived'    => (bool) $c->archived_at,
            'admin_notes' => $c->admin_notes,
            'received'    => $c->created_at?->format('M j, Y g:i A'),
            'received_ago'=> $c->created_at?->diffForHumans(),
            'replied_at'  => $c->replied_at?->format('M j, Y g:i A'),
            'replies'     => $c->replies->map(fn ($r) => [
                'subject' => $r->subject,
                'body'    => $r->body,
                'by'      => $r->user ? trim($r->user->first_name . ' ' . $r->user->last_name) : 'Admin',
                'at'      => $r->created_at?->format('M j, Y g:i A'),
                'ago'     => $r->created_at?->diffForHumans(),
            ])->values(),
            'urls' => [
                'meta'   => route('admin.contacts.meta', $c),
                'reply'  => route('admin.contacts.reply', $c),
                'status' => route('admin.contacts.status', $c),
                'delete' => route('admin.contacts.destroy', $c),
                'page'   => route('admin.contacts.show', $c),
            ],
        ];
    }
}
