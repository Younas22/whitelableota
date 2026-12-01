@extends('admin.layouts.app')
@section('page_class', 'pg-users-form')
@section('title', $user->exists ? 'Edit User' : 'Add User')

@php
    $v = fn ($k, $d = '') => old($k, $user->{$k} ?? $d);
    $selRole = (int) old('role_id', $user->role_id);
    $roleData = $roles->mapWithKeys(fn ($r) => [$r->id => collect($r->modules())->map(fn ($k) => $modules[$k]['label'])->values()]);
@endphp

@section('content')
<div class="cm">
    <section class="cm-banner">
        <div class="cm-banner-main">
            <span class="cm-banner-icon"><i class="bi {{ $user->exists ? 'bi-person-gear' : 'bi-person-plus' }}"></i></span>
            <div>
                <h2 class="cm-banner-title">{{ $user->exists ? 'Edit ' . trim($user->first_name . ' ' . $user->last_name) : 'Add User' }}</h2>
                <p class="cm-banner-sub">{{ $user->exists ? 'Update details, role and sign-in access.' : 'Create a team account and choose the role that decides which sections they see.' }}</p>
            </div>
        </div>
        <div class="cm-banner-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
    </section>

    @if($errors->any())
    <div class="alert alert-danger mb-0">Please fix the highlighted fields.</div>
    @endif

    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="cm-form-grid" novalidate>
        @csrf
        @if($user->exists) @method('PUT') @endif

        <div class="db-card">
            <div class="db-card-head"><div class="db-card-title"><i class="bi bi-person"></i> Account details</div></div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="first_name">First name *</label>
                    <input id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ $v('first_name') }}" required maxlength="100" autocomplete="off">
                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="last_name">Last name *</label>
                    <input id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ $v('last_name') }}" required maxlength="100" autocomplete="off">
                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="email">Email *</label>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $v('email') }}" required autocomplete="off">
                    <div class="form-text">Used to sign in.</div>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="phone">Phone</label>
                    <input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $v('phone') }}" maxlength="20">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-head"><div class="db-card-title"><i class="bi bi-shield-lock"></i> Role &amp; access</div>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-light btn-sm">Manage roles</a></div>
            @if($isSelf)
                <p class="cm-meta mb-3"><i class="bi bi-info-circle me-1"></i>You can't change your own role or status — ask another Administrator.</p>
            @endif
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="role_id">Role *</label>
                    <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror" @disabled($isSelf) required>
                        <option value="">Choose a role…</option>
                        @foreach($roles as $r)
                        <option value="{{ $r->id }}" @selected($selRole === $r->id)>{{ $r->name }}</option>
                        @endforeach
                    </select>
                    @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="status">Status *</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" @disabled($isSelf) required>
                        @foreach($statuses as $s)<option value="{{ $s }}" @selected($v('status', 'active') === $s)>{{ ucfirst($s) }}</option>@endforeach
                    </select>
                    <div class="form-text">Inactive users can't sign in.</div>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-12">
                    <div class="ur-access" id="roleAccess" aria-live="polite">
                        <span class="ur-access-label">Sidebar sections this role can open</span>
                        <div class="ur-chips" id="roleChips"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-head"><div class="db-card-title"><i class="bi bi-key"></i> Password</div></div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="password">{{ $user->exists ? 'New password' : 'Password *' }}</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" @unless($user->exists) required @endunless minlength="8">
                    <div class="form-text">{{ $user->exists ? 'Leave empty to keep the current password. ' : '' }}At least 8 characters, with letters and numbers.</div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
            </div>
        </div>

        <div class="cm-form-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a>
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $user->exists ? 'Save Changes' : 'Create User' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var roles = @json($roleData), sel = document.getElementById('role_id'), box = document.getElementById('roleChips');
    function render() {
        var list = roles[sel.value] || [];
        box.textContent = '';
        if (!sel.value) { box.innerHTML = '<span class="cm-meta">Choose a role to see what this user will have access to.</span>'; return; }
        list.forEach(function (label) {
            var s = document.createElement('span'); s.className = 'ur-chip';
            s.innerHTML = '<i class="bi bi-check2"></i>'; s.appendChild(document.createTextNode(label)); box.appendChild(s);
        });
    }
    sel.addEventListener('change', render); render();
})();
</script>
@endpush
