<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Roles = which sidebar sections (config/admin_modules.php) a team member may open. */
class RoleController extends Controller
{
    public function index()
    {
        return view('admin.roles.index', [
            'roles'    => Role::withCount('users')->orderByDesc('is_system')->orderBy('name')->get(),
            'modules'  => config('admin_modules.modules'),
            'sections' => config('admin_modules.sections'),
        ]);
    }

    public function create()
    {
        return $this->form(new Role(['permissions' => []]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $role = new Role($data);
        $role->slug = $this->uniqueSlug($data['name']);
        $role->save();

        return redirect()->route('admin.roles.index')->with('success', "Role \"{$role->name}\" created.");
    }

    public function edit(Role $role)
    {
        abort_if($role->is_system, 403, 'The Administrator role always has full access and cannot be changed.');
        return $this->form($role);
    }

    public function update(Request $request, Role $role)
    {
        abort_if($role->is_system, 403, 'The Administrator role always has full access and cannot be changed.');
        $role->update($this->validated($request, $role));

        return redirect()->route('admin.roles.index')->with('success', "Role \"{$role->name}\" updated. Changes apply on the users' next page load.");
    }

    public function destroy(Role $role)
    {
        if ($role->is_system) {
            return response()->json(['success' => false, 'message' => 'The Administrator role cannot be deleted.'], 422);
        }
        if ($n = $role->users()->count()) {
            return response()->json(['success' => false, 'message' => "{$n} user(s) still have this role. Give them another role first."], 422);
        }
        $role->delete();

        return response()->json(['success' => true, 'message' => 'Role deleted.']);
    }

    // ── helpers ──────────────────────────────────────────────────────────────

    private function form(Role $role)
    {
        return view('admin.roles.form', [
            'role'     => $role,
            'modules'  => config('admin_modules.modules'),
            'sections' => config('admin_modules.sections'),
        ]);
    }

    private function validated(Request $request, ?Role $role = null): array
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role?->id)],
            'description'   => ['nullable', 'string', 'max:255'],
            'permissions'   => ['required', 'array', 'min:1'],
            'permissions.*' => ['string', Rule::in(array_keys(config('admin_modules.modules')))],
        ], ['permissions.required' => 'Choose at least one section this role can open.']);

        $data['permissions'] = array_values(array_unique($data['permissions']));
        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'role';
        $slug = $base;
        for ($i = 2; Role::where('slug', $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }
        return $slug;
    }
}
