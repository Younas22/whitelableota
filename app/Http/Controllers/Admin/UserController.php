<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AdminListHelpers;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactReply;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/** Admin-panel team accounts (not website customers) and their roles. */
class UserController extends Controller
{
    use AdminListHelpers;

    private const STATUSES = ['active', 'inactive'];

    public function index(Request $request)
    {
        $filters = [
            'search' => trim((string) $request->get('search', '')),
            'role'   => (int) $request->get('role') ?: '',
            'status' => in_array($request->get('status'), self::STATUSES, true) ? $request->get('status') : '',
        ];
        $perPage = $this->perPage($request);

        $q = User::panelUsers()->with('role');
        if ($filters['search'] !== '') {
            $like = $this->likeTerm($filters['search']);
            $q->where(fn ($w) => $w->where('first_name', 'like', $like)->orWhere('last_name', 'like', $like)
                ->orWhere('email', 'like', $like)->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", [$like]));
        }
        if ($filters['role'] !== '') {
            $q->where('role_id', $filters['role']);
        }
        if ($filters['status'] !== '') {
            $filters['status'] === 'active' ? $q->where('status', 'active') : $q->where('status', '!=', 'active');
        }

        return view('admin.users.index', [
            'users'          => $q->orderByRaw("user_type = 'admin' DESC")->orderBy('first_name')->paginate($perPage)->withQueryString(),
            'roles'          => Role::orderByDesc('is_system')->orderBy('name')->get(),
            'filters'        => $filters,
            'perPage'        => $perPage,
            'perPageOptions' => $this->perPageOptions,
            'stats'          => [
                'total'    => User::panelUsers()->count(),
                'active'   => User::panelUsers()->where('status', 'active')->count(),
                'inactive' => User::panelUsers()->where('status', '!=', 'active')->count(),
                'admins'   => User::where('user_type', User::TYPE_ADMIN)->count(),
            ],
        ]);
    }

    public function create()
    {
        return $this->form(new User(['status' => 'active']));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, new User());
        $role = Role::findOrFail($data['role_id']);

        $user = new User([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] ?? null,
            'status'     => $data['status'],
            'password'   => Hash::make($data['password']),
        ]);
        $user->user_type = $role->isAdministrator() ? User::TYPE_ADMIN : User::TYPE_AGENT;
        $user->role_id = $role->id;
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('admin.users.index')->with('success', "{$user->full_name} can now sign in as {$role->name}.");
    }

    public function edit(User $user)
    {
        $this->guard($user);
        return $this->form($user);
    }

    public function update(Request $request, User $user)
    {
        $this->guard($user);
        $data = $this->validated($request, $user);
        $self = $user->is($request->user());

        // You cannot change your own role or status (prevents locking yourself out).
        $role = $self ? $user->role : Role::findOrFail($data['role_id']);
        $status = $self ? $user->status : $data['status'];

        $losesAdmin = $user->isAdmin() && (!$role?->isAdministrator() || $status !== 'active');
        if ($losesAdmin) {
            $this->ensureAnotherAdmin($user);
        }

        $user->fill([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] ?? null,
            'status'     => $status,
        ]);
        if ($role) {
            $user->role_id = $role->id;
            if ($role->isAdministrator()) {
                $user->user_type = User::TYPE_ADMIN;
            } elseif ($user->isAdmin()) {
                $user->user_type = User::TYPE_AGENT;
            }
        }
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', "{$user->full_name} updated.");
    }

    public function toggleStatus(Request $request, User $user)
    {
        $this->guard($user);
        if ($user->is($request->user())) {
            return response()->json(['success' => false, 'message' => 'You cannot deactivate your own account.'], 422);
        }
        $active = $user->status !== 'active';
        if (!$active && $user->isAdmin()) {
            $this->ensureAnotherAdmin($user);
        }
        $user->update(['status' => $active ? 'active' : 'inactive']);

        return response()->json(['success' => true, 'message' => $user->full_name . ($active ? ' activated.' : ' deactivated — they can no longer sign in.')]);
    }

    public function destroy(Request $request, User $user)
    {
        $this->guard($user);
        if ($user->is($request->user())) {
            return response()->json(['success' => false, 'message' => 'You cannot delete your own account.'], 422);
        }
        if ($user->isAdmin()) {
            $this->ensureAnotherAdmin($user);
        }
        $owns = BlogPost::where('author_id', $user->id)->exists()
            || ContactReply::where('user_id', $user->id)->exists();
        if ($owns) {
            return response()->json(['success' => false, 'message' => 'This user has authored posts or replies. Deactivate them instead so that history stays intact.'], 422);
        }
        $user->delete();

        return response()->json(['success' => true, 'message' => 'User deleted.']);
    }

    // ── helpers ──────────────────────────────────────────────────────────────

    private function form(User $user)
    {
        $actor = auth()->user();
        $roles = Role::orderByDesc('is_system')->orderBy('name')->get()
            ->reject(fn (Role $r) => $r->isAdministrator() && !$actor->isAdmin());

        return view('admin.users.form', [
            'user'     => $user,
            'roles'    => $roles,
            'modules'  => config('admin_modules.modules'),
            'statuses' => self::STATUSES,
            'isSelf'   => $user->exists && $user->is($actor),
        ]);
    }

    private function validated(Request $request, User $user): array
    {
        $actor = $request->user();
        $self = $user->exists && $user->is($actor);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'      => ['nullable', 'string', 'max:20'],
            'role_id'    => [$self ? 'nullable' : 'required', 'integer', 'exists:roles,id'],
            'status'     => [$self ? 'nullable' : 'required', Rule::in(self::STATUSES)],
            'password'   => [$user->exists ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [], ['role_id' => 'role']);

        if (!$self && !$actor->isAdmin() && Role::whereKey($data['role_id'])->value('slug') === Role::ADMIN_SLUG) {
            throw ValidationException::withMessages(['role_id' => 'Only an Administrator can give the Administrator role.']);
        }
        return $data;
    }

    /** Only panel accounts; only Administrators may change Administrator accounts. */
    private function guard(User $user): void
    {
        abort_if($user->user_type === User::TYPE_USER, 404);
        abort_if($user->isAdmin() && !auth()->user()->isAdmin(), 403, 'Only an Administrator can change an Administrator account.');
    }

    private function ensureAnotherAdmin(User $user): void
    {
        $others = User::where('user_type', User::TYPE_ADMIN)->where('status', 'active')->whereKeyNot($user->id)->exists();
        if (!$others) {
            throw ValidationException::withMessages(['role_id' => 'This is the only active Administrator. Make someone else an Administrator first.']);
        }
    }
}
