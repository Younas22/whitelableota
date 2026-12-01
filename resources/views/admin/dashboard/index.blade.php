@extends('admin.layouts.app')
@section('page_class', 'pg-dashboard')
@section('title', 'Dashboard')

@php
    $fmt = fn ($n) => number_format((float) $n);
    $tone = fn ($s) => match ($s) {
        'published', 'replied' => 'success',
        'read', 'scheduled' => 'info',
        'new', 'draft' => 'warning',
        'archived' => 'neutral',
        default => 'neutral',
    };
    $label = fn ($s) => ucwords(str_replace('_', ' ', (string) $s));
    $user = auth()->user();

    $cards = array_values(array_filter([
        $user->canAccess('contacts') ? ['icon' => 'bi-chat-left-text',    'title' => 'Contact Messages', 'value' => $kpis['messages'],  'note' => $fmt($kpis['new']) . ' new',  'url' => route('admin.contacts.index')] : null,
        $user->canAccess('contacts') ? ['icon' => 'bi-envelope-exclamation', 'title' => 'New Messages',  'value' => $kpis['new'],       'note' => 'not read yet',               'url' => route('admin.contacts.index', ['status' => 'new'])] : null,
        $user->canAccess('blog')     ? ['icon' => 'bi-journal-text',      'title' => 'Blog Posts',       'value' => $kpis['posts'],     'note' => $fmt($kpis['published']) . ' published', 'url' => route('admin.content.blog.index')] : null,
        $user->canAccess('blog')     ? ['icon' => 'bi-eye',               'title' => 'Total Blog Views', 'value' => $kpis['views'],     'note' => $fmt($kpis['categories']) . ' categories', 'url' => route('admin.content.blog.index')] : null,
    ]));

    $quick = array_values(array_filter([
        $user->canAccess('blog')             ? ['icon' => 'bi-pencil-square', 'label' => 'Write Blog Post',  'url' => route('admin.content.blog.create')] : null,
        $user->canAccess('contacts')         ? ['icon' => 'bi-inbox',         'label' => 'View Messages',    'url' => route('admin.contacts.index')] : null,
        $user->canAccess('settings_website') ? ['icon' => 'bi-sliders',       'label' => 'Website Settings', 'url' => route('admin.settings.website')] : null,
        $user->canAccess('settings_email')   ? ['icon' => 'bi-envelope-at',   'label' => 'Email Settings',   'url' => route('admin.settings.email')] : null,
        $user->canAccess('users')            ? ['icon' => 'bi-person-plus',   'label' => 'Add User',         'url' => route('admin.users.create')] : null,
    ]));
@endphp

@section('content')
<div class="db">

    <section class="db-kpis" aria-label="Key figures">
        @foreach($cards as $c)
            <a href="{{ $c['url'] }}" class="db-kpi">
                <div class="db-kpi-top">
                    <span class="db-kpi-icon"><i class="bi {{ $c['icon'] }}"></i></span>
                    <span class="db-kpi-title">{{ $c['title'] }}</span>
                </div>
                <div class="db-kpi-value">{{ $fmt($c['value']) }}</div>
                <div class="db-kpi-foot"><span class="db-kpi-note">{{ $c['note'] }}</span></div>
            </a>
        @endforeach
    </section>

    <section class="db-grid db-grid--2-1">
        <div class="db-card">
            <div class="db-card-head">
                <ul class="nav" role="tablist" style="gap:6px;">
                    @if($user->canAccess('contacts'))
                    <li><button class="db-tab active" data-bs-toggle="tab" data-bs-target="#rt-contacts" type="button" role="tab">Recent Messages</button></li>
                    @endif
                    @if($user->canAccess('blog'))
                    <li><button class="db-tab {{ $user->canAccess('contacts') ? '' : 'active' }}" data-bs-toggle="tab" data-bs-target="#rt-posts" type="button" role="tab">Recent Blog Posts</button></li>
                    @endif
                </ul>
            </div>
            <div class="tab-content">
                @if($user->canAccess('contacts'))
                <div class="tab-pane fade show active" id="rt-contacts" role="tabpanel">
                    @if($recentContacts->isEmpty())
                        <div class="db-empty"><i class="bi bi-chat-left-text"></i><p>No messages yet.</p></div>
                    @else
                    <div class="table-responsive"><table class="table db-table">
                        <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Received</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach($recentContacts as $m)
                        <tr>
                            <td><a href="{{ route('admin.contacts.show', $m) }}" class="db-strong">{{ $m->name }}</a></td>
                            <td><span class="db-ellipsis db-ellipsis--sm" title="{{ $m->email }}">{{ $m->email }}</span></td>
                            <td class="db-muted"><span class="db-ellipsis db-ellipsis--sm">{{ $m->subject ?: '—' }}</span></td>
                            <td class="db-nowrap">{{ $m->created_at?->format('M j, Y') }}</td>
                            <td><span class="db-badge is-{{ $tone($m->status) }}">{{ $label($m->status ?: 'new') }}</span></td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                    @endif
                    <div class="db-card-foot"><a href="{{ route('admin.contacts.index') }}">View all messages</a></div>
                </div>
                @endif

                @if($user->canAccess('blog'))
                <div class="tab-pane fade {{ $user->canAccess('contacts') ? '' : 'show active' }}" id="rt-posts" role="tabpanel">
                    @if($recentPosts->isEmpty())
                        <div class="db-empty"><i class="bi bi-journal-text"></i><p>No blog posts yet.</p></div>
                    @else
                    <div class="table-responsive"><table class="table db-table">
                        <thead><tr><th>Title</th><th>Category</th><th>Views</th><th>Created</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach($recentPosts as $p)
                        <tr>
                            <td><a href="{{ route('admin.content.blog.edit', $p) }}" class="db-strong"><span class="db-ellipsis">{{ $p->title }}</span></a></td>
                            <td class="db-muted">{{ $p->category->name ?? '—' }}</td>
                            <td>{{ $fmt($p->views_count) }}</td>
                            <td class="db-nowrap">{{ $p->created_at?->format('M j, Y') }}</td>
                            <td><span class="db-badge is-{{ $tone($p->status) }}">{{ $label($p->status) }}</span></td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                    @endif
                    <div class="db-card-foot"><a href="{{ route('admin.content.blog.index') }}">View all posts</a></div>
                </div>
                @endif
            </div>
        </div>

        <div class="db-card">
            <div class="db-card-head">
                <div class="db-card-title"><i class="bi bi-lightning"></i> Quick Actions</div>
            </div>
            <div class="db-quick">
                @foreach($quick as $q)
                <a href="{{ $q['url'] }}" class="db-quick-item">
                    <span class="db-quick-icon"><i class="bi {{ $q['icon'] }}"></i></span>
                    <span>{{ $q['label'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection
