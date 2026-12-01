@extends('admin.layouts.app')
@section('page_class', 'pg-roles-form')
@section('title', $role->exists ? 'Edit Role' : 'New Role')

@php
    $checked = old('permissions', $role->permissions ?? []);
    $grouped = collect($modules)->groupBy(fn ($m) => $m['section'], true);
@endphp

@section('content')
<div class="cm">
    <section class="cm-banner">
        <div class="cm-banner-main">
            <span class="cm-banner-icon"><i class="bi bi-shield-lock"></i></span>
            <div>
                <h2 class="cm-banner-title">{{ $role->exists ? 'Edit ' . $role->name : 'New Role' }}</h2>
                <p class="cm-banner-sub">Tick the sidebar sections people with this role can see and open. Everything else is hidden and blocked.</p>
            </div>
        </div>
        <div class="cm-banner-actions">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
    </section>

    @if($errors->any())
    <div class="alert alert-danger mb-0">Please fix the highlighted fields.</div>
    @endif

    <form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="cm-form-grid" id="roleForm">
        @csrf
        @if($role->exists) @method('PUT') @endif

        <div class="db-card">
            <div class="db-card-head"><div class="db-card-title"><i class="bi bi-card-text"></i> Role details</div></div>
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label" for="name">Role name *</label>
                    <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name) }}" required maxlength="100" placeholder="e.g. Sales, Support, Accounts">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="col-md-7"><label class="form-label" for="description">Description</label>
                    <input id="description" name="description" class="form-control @error('description') is-invalid @enderror" value="{{ old('description', $role->description) }}" maxlength="255" placeholder="What this role is for">
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-head">
                <div class="db-card-title"><i class="bi bi-layout-sidebar"></i> Sidebar access <span class="db-badge is-info" id="permCount">0</span></div>
                <div class="ur-bulk">
                    <button type="button" class="btn btn-light btn-sm" data-perm-all="1">Select all</button>
                    <button type="button" class="btn btn-light btn-sm" data-perm-all="0">Clear</button>
                </div>
            </div>
            @error('permissions')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror

            <div class="ur-perm-groups">
                @foreach($sections as $sKey => $sLabel)
                    @continue(!isset($grouped[$sKey]))
                    <fieldset class="ur-perm-group" data-group>
                        <legend class="ur-perm-legend">
                            <span>{{ $sLabel }}</span>
                            <label class="ur-perm-toggle"><input type="checkbox" class="form-check-input" data-group-toggle> All</label>
                        </legend>
                        <div class="ur-perm-grid">
                            @foreach($grouped[$sKey] as $key => $m)
                            <label class="ur-perm" for="perm_{{ $key }}">
                                <input type="checkbox" class="form-check-input" name="permissions[]" id="perm_{{ $key }}" value="{{ $key }}" @checked(in_array($key, $checked, true))>
                                <span class="ur-perm-icon"><i class="bi {{ $m['icon'] }}"></i></span>
                                <span class="ur-perm-name">{{ $m['label'] }}</span>
                            </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>
            <p class="cm-meta mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>"Users &amp; Roles" lets someone manage team accounts. Only Administrators can give the Administrator role or change Administrator accounts.</p>
        </div>

        <div class="cm-form-actions">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Cancel</a>
            <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $role->exists ? 'Save Role' : 'Create Role' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('roleForm');
    var boxes = function (scope) { return Array.prototype.slice.call((scope || form).querySelectorAll('input[name="permissions[]"]')); };
    function sync() {
        form.querySelectorAll('[data-group]').forEach(function (g) {
            var list = boxes(g), on = list.filter(function (b) { return b.checked; }).length, t = g.querySelector('[data-group-toggle]');
            t.checked = on === list.length; t.indeterminate = on > 0 && on < list.length;
        });
        boxes().forEach(function (b) { b.closest('.ur-perm').classList.toggle('is-on', b.checked); });
        document.getElementById('permCount').textContent = boxes().filter(function (b) { return b.checked; }).length + ' selected';
    }
    form.addEventListener('change', function (e) {
        if (e.target.matches('[data-group-toggle]')) {
            boxes(e.target.closest('[data-group]')).forEach(function (b) { b.checked = e.target.checked; });
        }
        sync();
    });
    form.querySelectorAll('[data-perm-all]').forEach(function (btn) {
        btn.addEventListener('click', function () { var on = btn.dataset.permAll === '1'; boxes().forEach(function (b) { b.checked = on; }); sync(); });
    });
    sync();
})();
</script>
@endpush
