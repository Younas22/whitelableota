@extends('admin.layouts.app')
@section('page_class', 'pg-users-index')
@section('title', 'Users')

@php
    $hasFilters = collect($filters)->filter()->isNotEmpty();
    $me = auth()->user();
@endphp

@section('content')
<div class="cm">
    <section class="cm-banner">
        <div class="cm-banner-main">
            <span class="cm-banner-icon"><i class="bi bi-person-gear"></i></span>
            <div>
                <h2 class="cm-banner-title">Users</h2>
                <p class="cm-banner-sub">Team members who can sign in to this panel, and the role that decides what they see.</p>
            </div>
        </div>
        <div class="cm-banner-actions">
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-shield-lock me-1"></i>Roles &amp; Permissions</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-person-plus me-1"></i>Add User</a>
            <button type="button" class="btn btn-light btn-sm" id="refreshBtn" aria-label="Refresh"><i class="bi bi-arrow-clockwise"></i></button>
        </div>
    </section>

    <section class="db-kpis" aria-label="User statistics">
        <a href="{{ route('admin.users.index') }}" class="db-kpi">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-people"></i></span><span class="db-kpi-title">Team Users</span></div>
            <div class="db-kpi-value">{{ number_format($stats['total']) }}</div>
            <div class="db-kpi-foot"><span class="db-kpi-note">Accounts with panel access</span></div>
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'active']) }}" class="db-kpi">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-person-check"></i></span><span class="db-kpi-title">Active</span></div>
            <div class="db-kpi-value">{{ number_format($stats['active']) }}</div>
            <div class="db-kpi-foot"><span class="db-kpi-note">Can sign in now</span></div>
        </a>
        <a href="{{ route('admin.users.index', ['status' => 'inactive']) }}" class="db-kpi">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-person-dash"></i></span><span class="db-kpi-title">Inactive</span></div>
            <div class="db-kpi-value">{{ number_format($stats['inactive']) }}</div>
            <div class="db-kpi-foot"><span class="db-kpi-note">Sign-in blocked</span></div>
        </a>
        <a href="{{ route('admin.roles.index') }}" class="db-kpi">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-shield-lock"></i></span><span class="db-kpi-title">Roles</span></div>
            <div class="db-kpi-value">{{ number_format($roles->count()) }}</div>
            <div class="db-kpi-foot"><span class="db-kpi-note">{{ $stats['admins'] }} {{ Str::plural('Administrator', $stats['admins']) }}</span></div>
        </a>
    </section>

    <form method="GET" action="{{ route('admin.users.index') }}" class="db-card cm-filters" id="filterForm">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <div class="cm-filter-grid">
            <div class="cm-field cm-field--search">
                <label class="form-label" for="fSearch">Search Users</label>
                <div class="cm-input-ico"><i class="bi bi-search"></i>
                    <input type="search" id="fSearch" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Name or email…"></div>
            </div>
            <div class="cm-field">
                <label class="form-label" for="fRole">Role</label>
                <select id="fRole" name="role" class="form-select">
                    <option value="">All Roles</option>
                    @foreach($roles as $r)<option value="{{ $r->id }}" @selected((int) $filters['role'] === $r->id)>{{ $r->name }}</option>@endforeach
                </select>
            </div>
            <div class="cm-field">
                <label class="form-label" for="fStatus">Status</label>
                <select id="fStatus" name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" @selected($filters['status'] === 'active')>Active</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="cm-filter-actions">
                <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Apply</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-light {{ $hasFilters ? '' : 'disabled' }}">Reset</a>
            </div>
        </div>
    </form>

    <section class="db-card cm-table-card">
        <div class="db-card-head">
            <div class="db-card-title">Team Members <span class="db-badge is-info">{{ number_format($users->total()) }}</span></div>
        </div>

        @if($users->isEmpty())
            <div class="db-empty"><i class="bi {{ $hasFilters ? 'bi-search' : 'bi-people' }}"></i>
                <p>{{ $hasFilters ? 'No users match these filters.' : 'No team users yet.' }}</p>
                @if($hasFilters)<a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm mt-2">Clear filters</a>@endif
            </div>
        @else
        <div class="table-responsive">
            <table class="table db-table cm-table">
                <thead><tr>
                    <th>User</th><th>Role</th><th>Access</th><th>Status</th><th>Last Active</th><th class="text-end">Actions</th>
                </tr></thead>
                <tbody>
                @foreach($users as $u)
                    @php
                        $name = trim($u->first_name . ' ' . $u->last_name);
                        $isMe = $u->is($me);
                        $locked = $u->isAdmin() && !$me->isAdmin();
                        $count = count($u->allowedModules());
                    @endphp
                    <tr>
                        <td>
                            <div class="cm-person">
                                <span class="cm-avatar">{{ $u->initials }}</span>
                                <div class="cm-person-text">
                                    <span class="cm-link">{{ $name }} @if($isMe)<span class="db-badge is-neutral">You</span>@endif</span>
                                    <a href="mailto:{{ $u->email }}" class="cm-email">{{ $u->email }}</a>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($u->role)
                                <span class="db-badge {{ $u->isAdmin() ? 'is-info' : 'is-neutral' }}"><i class="bi {{ $u->isAdmin() ? 'bi-shield-check' : 'bi-shield' }} me-1"></i>{{ $u->role->name }}</span>
                            @elseif($u->isAdmin())
                                <span class="db-badge is-info"><i class="bi bi-shield-check me-1"></i>Administrator</span>
                            @else
                                <span class="db-badge is-warning">No role</span>
                            @endif
                        </td>
                        <td class="db-nowrap">{{ $u->isAdmin() ? 'All sections' : $count . ' ' . Str::plural('section', $count) }}</td>
                        <td><span class="db-badge is-{{ $u->status === 'active' ? 'success' : 'neutral' }}">{{ $u->status === 'active' ? 'Active' : 'Inactive' }}</span></td>
                        <td class="db-nowrap">{{ $u->last_activity?->diffForHumans() ?? 'Never' }}</td>
                        <td class="text-end db-nowrap">
                            @if($locked)
                                <span class="cm-meta" title="Only an Administrator can change this account"><i class="bi bi-lock"></i></span>
                            @else
                            <a href="{{ route('admin.users.edit', $u) }}" class="cm-act" title="Edit" aria-label="Edit {{ $name }}"><i class="bi bi-pencil"></i></a>
                            @unless($isMe)
                            <div class="dropdown d-inline-block">
                                <button class="cm-act" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions"><i class="bi bi-three-dots-vertical"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item" type="button" data-row-url="{{ route('admin.users.status', $u) }}" data-row-method="POST"
                                        @if($u->status === 'active') data-confirm="Deactivate {{ $name }}? They will be signed out and can't sign in." @endif>
                                        <i class="bi {{ $u->status === 'active' ? 'bi-person-dash' : 'bi-person-check' }} me-2"></i>{{ $u->status === 'active' ? 'Deactivate' : 'Activate' }}</button></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><button class="dropdown-item text-danger" type="button" data-row-url="{{ route('admin.users.destroy', $u) }}" data-row-method="DELETE" data-confirm="Delete {{ $name }}? This cannot be undone."><i class="bi bi-trash me-2"></i>Delete</button></li>
                                </ul>
                            </div>
                            @endunless
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="cm-foot">
            <div class="db-muted">@if($users->total())Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ number_format($users->total()) }} users @else Showing 0 users @endif</div>
            <div class="cm-foot-right">
                <label class="db-muted" for="perPage">Rows</label>
                <select id="perPage" class="form-select form-select-sm db-select cm-perpage">
                    @foreach($perPageOptions as $n)<option value="{{ $n }}" @selected($n === $perPage)>{{ $n }}</option>@endforeach
                </select>
                {{ $users->onEachSide(1)->links() }}
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>window.tbp.listPage();</script>
@endpush
