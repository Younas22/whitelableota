@extends('admin.layouts.app')
@section('page_class', 'pg-roles-index')
@section('title', 'Roles & Permissions')

@section('content')
<div class="cm">
    <section class="cm-banner">
        <div class="cm-banner-main">
            <span class="cm-banner-icon"><i class="bi bi-shield-lock"></i></span>
            <div>
                <h2 class="cm-banner-title">Roles &amp; Permissions</h2>
                <p class="cm-banner-sub">A role decides which sidebar sections a team member can see and open.</p>
            </div>
        </div>
        <div class="cm-banner-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people me-1"></i>Users</a>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Role</a>
        </div>
    </section>

    <div class="ur-roles">
        @foreach($roles as $role)
            @php $keys = $role->modules(); @endphp
            <article class="db-card ur-role">
                <div class="ur-role-head">
                    <span class="db-kpi-icon"><i class="bi {{ $role->is_system ? 'bi-shield-check' : 'bi-shield' }}"></i></span>
                    <div class="ur-role-title">
                        <h3>{{ $role->name }}</h3>
                        <span class="cm-meta">{{ $role->users_count }} {{ Str::plural('user', $role->users_count) }} · {{ $role->is_system ? 'All sections' : count($keys) . ' ' . Str::plural('section', count($keys)) }}</span>
                    </div>
                    @if($role->is_system)
                        <span class="db-badge is-info">System</span>
                    @endif
                </div>
                @if($role->description)<p class="ur-role-desc">{{ $role->description }}</p>@endif

                <div class="ur-chips">
                    @if($role->is_system)
                        <span class="ur-chip"><i class="bi bi-check2-all"></i>Every section, including Users &amp; Roles</span>
                    @else
                        @foreach($keys as $k)
                            <span class="ur-chip"><i class="bi {{ $modules[$k]['icon'] }}"></i>{{ $modules[$k]['label'] }}</span>
                        @endforeach
                    @endif
                </div>

                <div class="ur-role-foot">
                    <a href="{{ route('admin.users.index', ['role' => $role->id]) }}" class="btn btn-light btn-sm"><i class="bi bi-people me-1"></i>View users</a>
                    @unless($role->is_system)
                    <div class="ur-role-actions">
                        <a href="{{ route('admin.roles.edit', $role) }}" class="cm-act" title="Edit role" aria-label="Edit {{ $role->name }}"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="cm-act" title="Delete role" aria-label="Delete {{ $role->name }}"
                                data-row-url="{{ route('admin.roles.destroy', $role) }}" data-row-method="DELETE" data-confirm="Delete the {{ $role->name }} role?"><i class="bi bi-trash"></i></button>
                    </div>
                    @endunless
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>window.tbp.listPage();</script>
@endpush
