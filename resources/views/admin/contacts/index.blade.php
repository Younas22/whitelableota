@extends('admin.layouts.app')
@section('page_class', 'pg-contacts-index')

@section('title', 'Contact Messages')

@php
    $statusTone = ['new' => 'warning', 'read' => 'neutral', 'replied' => 'success'];
    $prioTone = ['normal' => 'neutral', 'high' => 'warning', 'urgent' => 'danger'];
    $prioIcon = ['normal' => 'bi-dash-circle', 'high' => 'bi-arrow-up-circle', 'urgent' => 'bi-exclamation-circle'];
    $hasFilters = collect($filters)->except(['from', 'to'])->filter()->isNotEmpty();
    $exportQuery = request()->except(['page']);
@endphp

@section('content')
<div class="cm">

    {{-- ===== BANNER ===== --}}
    <section class="cm-banner">
        <div class="cm-banner-main">
            <span class="cm-banner-icon"><i class="bi bi-envelope-paper"></i></span>
            <div>
                <h2 class="cm-banner-title">Contact Messages</h2>
                <p class="cm-banner-sub">Manage client inquiries and communication.</p>
            </div>
        </div>
        <div class="cm-banner-actions">
            <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm" id="bulkBtn" data-bs-toggle="dropdown" aria-expanded="false" disabled>
                    <i class="bi bi-ui-checks me-1"></i>Bulk Actions <span class="cm-sel-count d-none" id="bulkCount">0</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><button class="dropdown-item" type="button" data-bulk="status" data-value="read"><i class="bi bi-envelope-open me-2"></i>Mark as Read</button></li>
                    <li><button class="dropdown-item" type="button" data-bulk="status" data-value="new"><i class="bi bi-envelope me-2"></i>Mark as Unread</button></li>
                    <li><button class="dropdown-item" type="button" data-bulk="status" data-value="replied"><i class="bi bi-reply me-2"></i>Mark as Replied</button></li>
                    <li><hr class="dropdown-divider"></li>
                    @if($filters['status'] === 'archived')
                    <li><button class="dropdown-item" type="button" data-bulk="archive" data-value="0"><i class="bi bi-arrow-counterclockwise me-2"></i>Restore Selected</button></li>
                    @else
                    <li><button class="dropdown-item" type="button" data-bulk="archive" data-value="1"><i class="bi bi-archive me-2"></i>Archive Selected</button></li>
                    @endif
                    <li><button class="dropdown-item text-danger" type="button" data-bulk="delete"><i class="bi bi-trash me-2"></i>Delete Selected</button></li>
                </ul>
            </div>
            <button type="button" class="btn btn-primary btn-sm" id="refreshBtn"><i class="bi bi-arrow-clockwise me-1"></i>Refresh</button>
        </div>
    </section>

    {{-- ===== STATS ===== --}}
    <section class="db-kpis cm-kpis" aria-label="Message statistics">
        <a href="{{ route('admin.contacts.index') }}" class="db-kpi">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-envelope"></i></span><span class="db-kpi-title">Total Messages</span></div>
            <div class="db-kpi-value">{{ number_format($stats['total']) }}</div>
            <div class="db-kpi-foot">
                @if($stats['growth'] === null)
                    <span class="db-trend is-flat"><i class="bi bi-dash"></i>{{ $stats['this_month'] }} received this month</span>
                @else
                    <span class="db-trend {{ $stats['growth'] >= 0 ? 'is-up' : 'is-down' }}"><i class="bi {{ $stats['growth'] >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i>{{ $stats['growth'] > 0 ? '+' : '' }}{{ $stats['growth'] }}% vs last month</span>
                @endif
                @if($stats['archived'])<span class="db-kpi-note">{{ $stats['archived'] }} archived</span>@endif
            </div>
        </a>
        <a href="{{ route('admin.contacts.index', ['status' => 'new']) }}" class="db-kpi {{ $stats['new'] ? 'cm-kpi-attn' : '' }}">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-clock"></i></span><span class="db-kpi-title">New Messages</span></div>
            <div class="db-kpi-value">{{ number_format($stats['new']) }}</div>
            <div class="db-kpi-foot">
                @if($stats['new'])
                    <span class="db-trend is-warn"><i class="bi bi-exclamation-circle"></i>Needs attention{{ $stats['urgent_new'] ? ' · ' . $stats['urgent_new'] . ' high/urgent' : '' }}</span>
                @else
                    <span class="db-trend is-flat"><i class="bi bi-check2"></i>All caught up</span>
                @endif
            </div>
        </a>
        <a href="{{ route('admin.contacts.index', ['status' => 'replied']) }}" class="db-kpi">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-check-circle"></i></span><span class="db-kpi-title">Replied</span></div>
            <div class="db-kpi-value">{{ number_format($stats['replied']) }}</div>
            <div class="db-kpi-foot">
                <span class="db-kpi-note">{{ $stats['reply_rate'] !== null ? $stats['reply_rate'] . '% of all messages' : 'No messages yet' }}</span>
            </div>
        </a>
        <div class="db-kpi" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="bottom"
             title="Average time from receiving a message to the first reply sent from this panel. Messages only marked as replied (no reply sent here) are not counted.">
            <div class="db-kpi-top"><span class="db-kpi-icon"><i class="bi bi-stopwatch"></i></span><span class="db-kpi-title">Avg Response Time</span></div>
            <div class="db-kpi-value">{{ $stats['avg_response'] ?? '—' }}</div>
            <div class="db-kpi-foot">
                <span class="db-kpi-note">{{ $stats['timed_replies'] ? 'Based on ' . $stats['timed_replies'] . ' panel ' . \Illuminate\Support\Str::plural('reply', $stats['timed_replies']) : 'Starts with the first reply sent from this panel' }}</span>
            </div>
        </div>
    </section>

    {{-- ===== FILTERS ===== --}}
    <form method="GET" action="{{ route('admin.contacts.index') }}" class="db-card cm-filters" id="filterForm">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <div class="cm-filter-grid">
            <div class="cm-field cm-field--search">
                <label class="form-label" for="fSearch">Search Messages</label>
                <div class="cm-input-ico">
                    <i class="bi bi-search"></i>
                    <input type="search" id="fSearch" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Name, email, subject or message…">
                </div>
            </div>
            <div class="cm-field">
                <label class="form-label" for="fStatus">Status</label>
                <select id="fStatus" name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="new" @selected($filters['status'] === 'new')>New (unread)</option>
                    <option value="read" @selected($filters['status'] === 'read')>Read</option>
                    <option value="replied" @selected($filters['status'] === 'replied')>Replied</option>
                    <option value="archived" @selected($filters['status'] === 'archived')>Archived</option>
                </select>
            </div>
            <div class="cm-field">
                <label class="form-label" for="fService">Service</label>
                <select id="fService" name="service" class="form-select">
                    <option value="">All Services</option>
                    @foreach($services as $s)
                    <option value="{{ $s }}" @selected($filters['service'] === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cm-field">
                <label class="form-label" for="fPriority">Priority</label>
                <select id="fPriority" name="priority" class="form-select">
                    <option value="">All Priorities</option>
                    @foreach(\App\Models\Contact::PRIORITIES as $k => $v)
                    <option value="{{ $k }}" @selected($filters['priority'] === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cm-field">
                <label class="form-label" for="fDate">Date Range</label>
                <select id="fDate" name="date" class="form-select">
                    <option value="">All Time</option>
                    @foreach($dateRanges as $k => $v)
                    <option value="{{ $k }}" @selected($filters['date'] === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cm-field cm-field--custom {{ $filters['date'] === 'custom' ? '' : 'd-none' }}" id="fCustom">
                <label class="form-label">From – To</label>
                <div class="cm-dates">
                    <input type="date" name="from" value="{{ $filters['from'] }}" class="form-control" aria-label="From">
                    <input type="date" name="to" value="{{ $filters['to'] }}" class="form-control" aria-label="To">
                </div>
            </div>
            <div class="cm-filter-actions">
                <button type="submit" class="btn btn-primary" id="applyBtn"><i class="bi bi-funnel me-1"></i>Apply</button>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-light {{ $hasFilters ? '' : 'disabled' }}" @if(!$hasFilters) aria-disabled="true" @endif>Reset</a>
            </div>
        </div>
    </form>

    {{-- ===== TABLE ===== --}}
    <section class="db-card cm-table-card">
        <div class="db-card-head">
            <div class="db-card-title">
                {{ $filters['status'] === 'archived' ? 'Archived Messages' : 'Messages' }}
                <span class="db-badge is-info">{{ number_format($contacts->total()) }}</span>
                <span class="cm-selected d-none" id="selectedLabel"></span>
            </div>
            <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="dropdown" aria-expanded="false" @disabled($contacts->total() === 0)>
                    <i class="bi bi-download me-1"></i>Export
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('admin.contacts.export', $exportQuery + ['format' => 'csv']) }}"><i class="bi bi-filetype-csv me-2"></i>CSV (opens in Excel)</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.contacts.export', $exportQuery + ['format' => 'pdf']) }}"><i class="bi bi-filetype-pdf me-2"></i>PDF</a></li>
                    <li><span class="dropdown-item-text cm-export-note">Uses the filters above</span></li>
                </ul>
            </div>
        </div>

        @if($contacts->isEmpty())
            <div class="db-empty">
                <i class="bi {{ $hasFilters ? 'bi-search' : 'bi-envelope-open' }}"></i>
                <p>{{ $hasFilters ? 'No messages match these filters.' : 'No contact messages yet. Messages sent from the website contact form appear here.' }}</p>
                @if($hasFilters)<a href="{{ route('admin.contacts.index') }}" class="btn btn-light btn-sm mt-2">Clear filters</a>@endif
            </div>
        @else
        <div class="table-responsive">
            <table class="table db-table cm-table">
                <thead>
                    <tr>
                        <th class="cm-col-check"><input type="checkbox" class="form-check-input" id="checkAll" aria-label="Select all on this page"></th>
                        <th>Contact Details</th>
                        <th>Service</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th>Priority</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($contacts as $c)
                    <tr class="{{ $c->status === 'new' ? 'cm-unread' : '' }}" data-id="{{ $c->id }}">
                        <td class="cm-col-check"><input type="checkbox" class="form-check-input cm-check" value="{{ $c->id }}" aria-label="Select message from {{ $c->name }}"></td>
                        <td>
                            <div class="cm-person">
                                <span class="cm-avatar">{{ $c->initials }}</span>
                                <div class="cm-person-text">
                                    <button type="button" class="cm-link js-open" data-id="{{ $c->id }}">{{ $c->name }}</button>
                                    <a href="mailto:{{ $c->email }}" class="cm-email">{{ $c->email }}</a>
                                </div>
                            </div>
                        </td>
                        <td>@if($c->service)<span class="cm-chip">{{ $c->service }}</span>@else<span class="db-muted">—</span>@endif</td>
                        <td class="cm-subject-cell">
                            <div class="cm-subject">{{ $c->subject }}</div>
                            <div class="cm-preview">{{ \Illuminate\Support\Str::limit($c->preview, 90) }}</div>
                        </td>
                        <td>
                            <span class="db-badge is-{{ $statusTone[$c->status] ?? 'neutral' }}">{{ \App\Models\Contact::STATUSES[$c->status] ?? $c->status }}</span>
                            @if($c->archived_at)<span class="db-badge is-neutral">Archived</span>@endif
                            @if($c->replies_count)<div class="cm-meta"><i class="bi bi-reply"></i> {{ $c->replies_count }} sent</div>@endif
                        </td>
                        <td class="db-nowrap">
                            <div>{{ $c->created_at->format('M j, Y') }}</div>
                            <div class="cm-meta">{{ $c->created_at->format('g:i A') }} · {{ $c->created_at->diffForHumans() }}</div>
                        </td>
                        <td><span class="db-badge is-{{ $prioTone[$c->priority] ?? 'neutral' }}"><i class="bi {{ $prioIcon[$c->priority] ?? 'bi-dash-circle' }} me-1"></i>{{ \App\Models\Contact::PRIORITIES[$c->priority] ?? 'Normal' }}</span></td>
                        <td class="text-end db-nowrap">
                            <button type="button" class="cm-act js-open" data-id="{{ $c->id }}" title="View message" aria-label="View message"><i class="bi bi-eye"></i></button>
                            <div class="dropdown d-inline-block">
                                <button class="cm-act" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions"><i class="bi bi-three-dots-vertical"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item js-open" type="button" data-id="{{ $c->id }}" data-reply="1"><i class="bi bi-reply me-2"></i>Reply</button></li>
                                    @if($c->status === 'new')
                                    <li><button class="dropdown-item" type="button" data-row="status" data-value="read" data-id="{{ $c->id }}"><i class="bi bi-envelope-open me-2"></i>Mark as Read</button></li>
                                    @else
                                    <li><button class="dropdown-item" type="button" data-row="status" data-value="new" data-id="{{ $c->id }}"><i class="bi bi-envelope me-2"></i>Mark as Unread</button></li>
                                    @endif
                                    <li><button class="dropdown-item" type="button" data-row="archive" data-value="{{ $c->archived_at ? 0 : 1 }}" data-id="{{ $c->id }}"><i class="bi {{ $c->archived_at ? 'bi-arrow-counterclockwise' : 'bi-archive' }} me-2"></i>{{ $c->archived_at ? 'Restore' : 'Archive' }}</button></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.contacts.show', $c) }}"><i class="bi bi-box-arrow-up-right me-2"></i>Open full page</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><button class="dropdown-item text-danger" type="button" data-row="delete" data-id="{{ $c->id }}"><i class="bi bi-trash me-2"></i>Delete</button></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <div class="cm-foot">
            <div class="db-muted">
                @if($contacts->total())
                    Showing {{ number_format($contacts->firstItem()) }} to {{ number_format($contacts->lastItem()) }} of {{ number_format($contacts->total()) }} entries
                @else
                    Showing 0 entries
                @endif
            </div>
            <div class="cm-foot-right">
                <label class="db-muted" for="perPage">Rows</label>
                <select id="perPage" class="form-select form-select-sm db-select cm-perpage">
                    @foreach($perPageOptions as $n)
                    <option value="{{ $n }}" @selected($n === $perPage)>{{ $n }}</option>
                    @endforeach
                </select>
                {{ $contacts->onEachSide(1)->links() }}
            </div>
        </div>
    </section>
</div>

{{-- ===== DETAIL DRAWER ===== --}}
<div class="offcanvas offcanvas-end cm-drawer" tabindex="-1" id="cmDrawer" aria-labelledby="cmDrawerTitle">
    <div class="offcanvas-header cm-drawer-head">
        <div class="cm-person">
            <span class="cm-avatar cm-avatar--lg" id="dAvatar"></span>
            <div class="cm-person-text">
                <h5 class="offcanvas-title" id="cmDrawerTitle">Loading…</h5>
                <a href="#" class="cm-email" id="dEmail"></a>
                <div class="cm-drawer-badges"><span class="db-badge" id="dStatus"></span><span class="db-badge is-neutral d-none" id="dArchived">Archived</span><span class="cm-meta" id="dReceived"></span></div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body cm-drawer-body">
        <div class="cm-drawer-loading" id="dLoading"><span class="spinner-border spinner-border-sm"></span> Loading message…</div>
        <div class="cm-drawer-error d-none" id="dError"></div>

        <div id="dContent" class="d-none">
            <section class="cm-block">
                <h6 class="cm-block-title">Contact</h6>
                <dl class="cm-dl">
                    <dt>Name</dt><dd id="dName"></dd>
                    <dt>Email</dt><dd id="dEmail2"></dd>
                    <dt>Service</dt><dd id="dService"></dd>
                    <dt>Priority</dt>
                    <dd>
                        <select class="form-select form-select-sm db-select" id="dPriority" aria-label="Priority">
                            @foreach(\App\Models\Contact::PRIORITIES as $k => $v)
                            <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </dd>
                </dl>
            </section>

            <section class="cm-block">
                <h6 class="cm-block-title">Conversation</h6>
                <ol class="cm-thread" id="dThread"></ol>
            </section>

            <section class="cm-block cm-reply d-none" id="dReplyBox">
                <h6 class="cm-block-title">Reply</h6>
                <form id="dReplyForm" novalidate>
                    <div class="mb-2">
                        <label class="form-label" for="dTo">To</label>
                        <input type="email" class="form-control" id="dTo" readonly>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="dSubject">Subject</label>
                        <input type="text" class="form-control" id="dSubject" maxlength="200" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="dBody">Message</label>
                        <textarea class="form-control" id="dBody" rows="7" maxlength="10000" required placeholder="Write your reply…"></textarea>
                        <div class="form-text">Sent from your Email Settings sender. Their original message is quoted below your reply.</div>
                    </div>
                    <div class="cm-reply-actions">
                        <button type="button" class="btn btn-light" id="dReplyCancel">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="dReplySend"><i class="bi bi-send me-1"></i>Send Reply</button>
                    </div>
                </form>
            </section>

            <section class="cm-block">
                <h6 class="cm-block-title">Internal notes <span class="cm-meta">· only visible to admins, never emailed</span></h6>
                <textarea class="form-control" id="dNotes" rows="3" maxlength="5000" placeholder="Follow-up details, who is handling it…"></textarea>
                <div class="cm-notes-actions"><button type="button" class="btn btn-light btn-sm" id="dNotesSave">Save note</button></div>
            </section>
        </div>
    </div>

    <div class="cm-drawer-foot">
        <button type="button" class="btn btn-primary btn-sm" id="dReplyBtn"><i class="bi bi-reply me-1"></i>Reply</button>
        <button type="button" class="btn btn-light btn-sm" id="dReadBtn"></button>
        <button type="button" class="btn btn-light btn-sm" id="dArchiveBtn"></button>
        <button type="button" class="btn btn-outline-danger btn-sm ms-auto" id="dDeleteBtn"><i class="bi bi-trash me-1"></i>Delete</button>
    </div>
</div>

<div class="cm-toasts" id="cmToasts" aria-live="polite"></div>
@endsection

@push('scripts')
<script>
(function () {
    var CSRF = document.querySelector('meta[name="csrf-token"]').content;
    var URLS = {
        show: @json(url('admin/contacts')) + '/',
        bulkStatus: @json(route('admin.contacts.bulk-status')),
        bulkArchive: @json(route('admin.contacts.bulk-archive')),
        bulkDelete: @json(route('admin.contacts.bulk-delete')),
    };

    // ── helpers ──
    function toast(msg, ok) {
        var t = document.createElement('div');
        t.className = 'cm-toast ' + (ok === false ? 'is-error' : 'is-ok');
        t.setAttribute('role', 'status');
        t.innerHTML = '<i class="bi ' + (ok === false ? 'bi-exclamation-circle' : 'bi-check-circle') + '"></i><span></span>';
        t.querySelector('span').textContent = msg;
        document.getElementById('cmToasts').appendChild(t);
        setTimeout(function () { t.remove(); }, 4200);
    }
    function api(url, method, body) {
        return fetch(url, {
            method: method,
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
            body: body ? JSON.stringify(body) : undefined,
        }).then(function (r) {
            return r.json().catch(function () { return {}; }).then(function (j) {
                if (!r.ok || j.success === false) {
                    var msg = j.message || 'Something went wrong.';
                    if (j.errors) msg = Object.values(j.errors).flat().join(' ');
                    throw new Error(msg);
                }
                return j;
            });
        });
    }
    function busy(btn, on, label) {
        if (!btn) return;
        if (on) { btn.dataset.html = btn.innerHTML; btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + (label || 'Working…'); }
        else { btn.disabled = false; if (btn.dataset.html) btn.innerHTML = btn.dataset.html; }
    }
    function reloadSoon() { setTimeout(function () { window.location.reload(); }, 700); }

    // tooltips
    document.querySelectorAll('.pg-contacts-index [data-bs-toggle="tooltip"]').forEach(function (el) { if (window.bootstrap) new bootstrap.Tooltip(el); });

    // ── filters ──
    var dateSel = document.getElementById('fDate');
    dateSel.addEventListener('change', function () { document.getElementById('fCustom').classList.toggle('d-none', dateSel.value !== 'custom'); });
    document.getElementById('filterForm').addEventListener('submit', function () { busy(document.getElementById('applyBtn'), true, 'Applying…'); });
    document.getElementById('perPage').addEventListener('change', function () {
        var u = new URL(window.location.href); u.searchParams.set('per_page', this.value); u.searchParams.delete('page'); window.location = u;
    });
    document.getElementById('refreshBtn').addEventListener('click', function () { busy(this, true, 'Refreshing…'); window.location.reload(); });

    // ── selection + bulk ──
    var checks = Array.prototype.slice.call(document.querySelectorAll('.cm-check'));
    var checkAll = document.getElementById('checkAll');
    function selected() { return checks.filter(function (c) { return c.checked; }).map(function (c) { return parseInt(c.value, 10); }); }
    function syncSel() {
        var ids = selected();
        document.getElementById('bulkBtn').disabled = !ids.length;
        var cnt = document.getElementById('bulkCount');
        cnt.textContent = ids.length; cnt.classList.toggle('d-none', !ids.length);
        var lab = document.getElementById('selectedLabel');
        lab.textContent = ids.length + ' selected'; lab.classList.toggle('d-none', !ids.length);
        if (checkAll) { checkAll.checked = ids.length && ids.length === checks.length; checkAll.indeterminate = ids.length > 0 && ids.length < checks.length; }
        checks.forEach(function (c) { c.closest('tr').classList.toggle('is-selected', c.checked); });
    }
    checks.forEach(function (c) { c.addEventListener('change', syncSel); });
    if (checkAll) checkAll.addEventListener('change', function () { checks.forEach(function (c) { c.checked = checkAll.checked; }); syncSel(); });

    document.querySelectorAll('[data-bulk]').forEach(function (b) {
        b.addEventListener('click', function () {
            var ids = selected(); if (!ids.length) return;
            var kind = b.dataset.bulk, req;
            if (kind === 'delete') {
                if (!confirm('Delete ' + ids.length + ' message(s)? This cannot be undone.')) return;
                req = api(URLS.bulkDelete, 'POST', { contact_ids: ids });
            } else if (kind === 'archive') {
                req = api(URLS.bulkArchive, 'POST', { contact_ids: ids, archive: b.dataset.value === '1' });
            } else {
                req = api(URLS.bulkStatus, 'POST', { contact_ids: ids, status: b.dataset.value });
            }
            busy(document.getElementById('bulkBtn'), true);
            req.then(function (j) { toast(j.message); checks.forEach(function (c) { c.checked = false; }); reloadSoon(); })
               .catch(function (e) { toast(e.message, false); busy(document.getElementById('bulkBtn'), false); });
        });
    });

    // ── row menu actions ──
    document.querySelectorAll('[data-row]').forEach(function (b) {
        b.addEventListener('click', function () {
            var id = b.dataset.id, kind = b.dataset.row, req;
            if (kind === 'delete') {
                if (!confirm('Delete this message? This cannot be undone.')) return;
                req = api(URLS.show + id, 'DELETE');
            } else if (kind === 'archive') {
                req = api(URLS.show + id + '/meta', 'PATCH', { archived: b.dataset.value === '1' });
            } else {
                req = api(URLS.show + id + '/status', 'PATCH', { status: b.dataset.value });
            }
            req.then(function (j) { toast(j.message || 'Done.'); reloadSoon(); }).catch(function (e) { toast(e.message, false); });
        });
    });

    // ── drawer ──
    var drawerEl = document.getElementById('cmDrawer');
    var drawer = window.bootstrap ? new bootstrap.Offcanvas(drawerEl) : null;
    var current = null, dirty = false, sending = false;
    var el = function (id) { return document.getElementById(id); };

    function renderDrawer(c) {
        current = c;
        el('dAvatar').textContent = c.initials;
        el('cmDrawerTitle').textContent = c.name;
        el('dEmail').textContent = c.email; el('dEmail').href = 'mailto:' + c.email;
        var tone = { new: 'warning', read: 'neutral', replied: 'success' }[c.status] || 'neutral';
        el('dStatus').className = 'db-badge is-' + tone; el('dStatus').textContent = c.status_label;
        el('dArchived').classList.toggle('d-none', !c.archived);
        el('dReceived').textContent = c.received + ' · ' + c.received_ago;
        el('dName').textContent = c.name;
        el('dEmail2').textContent = c.email;
        el('dService').textContent = c.service || '—';
        el('dPriority').value = c.priority;
        el('dNotes').value = c.admin_notes || '';

        // conversation: original message, then replies (oldest first). textContent only — no HTML from visitors.
        var thread = el('dThread'); thread.innerHTML = '';
        function item(kind, title, meta, subject, body) {
            var li = document.createElement('li'); li.className = 'cm-msg cm-msg--' + kind;
            var h = document.createElement('div'); h.className = 'cm-msg-head';
            var t = document.createElement('strong'); t.textContent = title; h.appendChild(t);
            var m = document.createElement('span'); m.className = 'cm-meta'; m.textContent = meta; h.appendChild(m);
            li.appendChild(h);
            if (subject) { var s = document.createElement('div'); s.className = 'cm-msg-subject'; s.textContent = subject; li.appendChild(s); }
            var b = document.createElement('div'); b.className = 'cm-msg-body'; b.textContent = body; li.appendChild(b);
            thread.appendChild(li);
        }
        item('in', c.name, c.received, c.subject, c.message);
        c.replies.slice().reverse().forEach(function (r) { item('out', 'Reply by ' + r.by, r.at + ' · ' + r.ago, r.subject, r.body); });

        el('dTo').value = c.email;
        el('dSubject').value = c.subject ? 'Re: ' + c.subject.replace(/^re:\s*/i, '') : 'Re: Your message to ' + @json(config('app.name'));
        el('dReadBtn').innerHTML = c.status === 'new' ? '<i class="bi bi-envelope-open me-1"></i>Mark as Read' : '<i class="bi bi-envelope me-1"></i>Mark as Unread';
        el('dArchiveBtn').innerHTML = c.archived ? '<i class="bi bi-arrow-counterclockwise me-1"></i>Restore' : '<i class="bi bi-archive me-1"></i>Archive';
        el('dLoading').classList.add('d-none'); el('dError').classList.add('d-none'); el('dContent').classList.remove('d-none');
    }

    function openDrawer(id, withReply) {
        current = null;
        el('dContent').classList.add('d-none'); el('dError').classList.add('d-none'); el('dLoading').classList.remove('d-none');
        el('dReplyBox').classList.add('d-none');
        el('cmDrawerTitle').textContent = 'Loading…'; el('dEmail').textContent = ''; el('dAvatar').textContent = '';
        drawer && drawer.show();
        api(URLS.show + id, 'GET').then(function (j) {
            renderDrawer(j.contact);
            var row = document.querySelector('tr[data-id="' + id + '"]');
            if (row && row.classList.contains('cm-unread')) { row.classList.remove('cm-unread'); dirty = true; }
            if (withReply) showReply();
        }).catch(function (e) {
            el('dLoading').classList.add('d-none'); el('dError').textContent = e.message; el('dError').classList.remove('d-none');
        });
    }
    document.querySelectorAll('.js-open').forEach(function (b) {
        b.addEventListener('click', function () { openDrawer(b.dataset.id, b.dataset.reply === '1'); });
    });
    drawerEl.addEventListener('hidden.bs.offcanvas', function () { if (dirty) window.location.reload(); });

    function showReply() {
        el('dReplyBox').classList.remove('d-none');
        el('dReplyBox').scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(function () { el('dBody').focus(); }, 250);
    }
    el('dReplyBtn').addEventListener('click', function () { if (current) showReply(); });
    el('dReplyCancel').addEventListener('click', function () { el('dReplyBox').classList.add('d-none'); });

    el('dReplyForm').addEventListener('submit', function (e) {
        e.preventDefault();
        if (!current || sending) return;
        var subject = el('dSubject').value.trim(), body = el('dBody').value.trim();
        if (!subject || body.length < 2) { toast('Write a subject and a message first.', false); return; }
        sending = true; busy(el('dReplySend'), true, 'Sending…');
        api(current.urls.reply, 'POST', { subject: subject, body: body })
            .then(function (j) { toast(j.message); el('dBody').value = ''; el('dReplyBox').classList.add('d-none'); renderDrawer(j.contact); dirty = true; })
            .catch(function (err) { toast(err.message, false); })
            .finally(function () { sending = false; busy(el('dReplySend'), false); });
    });

    el('dPriority').addEventListener('change', function () {
        if (!current) return;
        api(current.urls.meta, 'PATCH', { priority: this.value })
            .then(function (j) { renderDrawer(j.contact); dirty = true; toast('Priority set to ' + el('dPriority').selectedOptions[0].text + '.'); })
            .catch(function (e) { toast(e.message, false); });
    });
    el('dNotesSave').addEventListener('click', function () {
        if (!current) return;
        var btn = this; busy(btn, true, 'Saving…');
        api(current.urls.meta, 'PATCH', { admin_notes: el('dNotes').value })
            .then(function (j) { renderDrawer(j.contact); toast('Note saved.'); })
            .catch(function (e) { toast(e.message, false); })
            .finally(function () { busy(btn, false); });
    });
    el('dReadBtn').addEventListener('click', function () {
        if (!current) return;
        var next = current.status === 'new' ? 'read' : 'new';
        api(current.urls.status, 'PATCH', { status: next })
            .then(function () {
                current.status = next;
                current.status_label = next === 'new' ? 'New' : 'Read';
                renderDrawer(current); dirty = true;
                toast(next === 'new' ? 'Marked as unread.' : 'Marked as read.');
            })
            .catch(function (e) { toast(e.message, false); });
    });
    el('dArchiveBtn').addEventListener('click', function () {
        if (!current) return;
        api(current.urls.meta, 'PATCH', { archived: !current.archived })
            .then(function (j) { renderDrawer(j.contact); dirty = true; toast(j.contact.archived ? 'Archived.' : 'Restored.'); })
            .catch(function (e) { toast(e.message, false); });
    });
    el('dDeleteBtn').addEventListener('click', function () {
        if (!current || !confirm('Delete this message from ' + current.name + '? This cannot be undone.')) return;
        api(current.urls.delete, 'DELETE')
            .then(function (j) { toast(j.message || 'Deleted.'); dirty = true; drawer && drawer.hide(); })
            .catch(function (e) { toast(e.message, false); });
    });
})();
</script>
@endpush
