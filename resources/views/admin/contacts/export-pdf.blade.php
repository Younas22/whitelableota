<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Messages</title>
<style>
    @page { margin: 28px 30px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.5pt; color: #111827; }
    h1 { font-size: 14pt; color: #1E3A8A; margin: 0 0 2px; }
    .meta { color: #4B5563; font-size: 8pt; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #2563EB; color: #fff; text-align: left; padding: 6px; font-size: 7.5pt; text-transform: uppercase; }
    td { padding: 6px; border-bottom: 1px solid #E5E7EB; vertical-align: top; }
    tr:nth-child(even) td { background: #F9FAFB; }
</style>
</head>
<body>
    <h1>Contact Messages</h1>
    <div class="meta">
        Exported {{ now()->format('M j, Y g:i A') }} · {{ $rows->count() }} message(s)
        @if($filters['search']) · search "{{ $filters['search'] }}"@endif
        @if($filters['status']) · status {{ $filters['status'] }}@endif
        @if($filters['service']) · service {{ $filters['service'] }}@endif
        @if($filters['priority']) · priority {{ $filters['priority'] }}@endif
        @if($rows->count() >= 1000) · first 1,000 rows (use CSV for all)@endif
    </div>
    <table>
        <thead><tr><th>Sender</th><th>Email</th><th>Service</th><th>Subject</th><th>Status</th><th>Priority</th><th>Received</th></tr></thead>
        <tbody>
        @foreach($rows as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->service ?: '—' }}</td>
                <td>{{ \Illuminate\Support\Str::limit($c->subject, 70) }}</td>
                <td>{{ \App\Models\Contact::STATUSES[$c->status] ?? $c->status }}{{ $c->archived_at ? ' (archived)' : '' }}</td>
                <td>{{ \App\Models\Contact::PRIORITIES[$c->priority] ?? $c->priority }}</td>
                <td>{{ $c->created_at?->format('M j, Y g:i A') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
