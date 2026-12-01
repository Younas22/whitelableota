@extends('common.layout')
@section('content')

<style>
    body { font-family: 'Inter', sans-serif; }

    .fp-grad-text {
        color: #2563eb;
    }
    .fp-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a;
        padding: 5px 13px; border-radius: 100px; font-size: .7rem; font-weight: 700; letter-spacing: .03em;
    }

    /* Buttons */
    .fp-btn-primary {
        display: inline-flex; align-items: center; gap: 6px;
        background: #2563eb; color: #fff;
        padding: 10px 24px; border-radius: 0; font-weight: 700; font-size: .82rem;
        text-decoration: none; transition: all .2s; border: none; cursor: pointer;
        box-shadow: 0 4px 14px -2px rgba(37,99,235,.35);
    }
    .fp-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 22px -2px rgba(37,99,235,.48); color: #fff; }

    /* Breadcrumb */
    .bl-breadcrumb {
        background: #f8faff; border-bottom: 1px solid #e5e9f5; padding: 10px 0;
    }
    .bl-breadcrumb a { color: #2563eb; font-size: .75rem; font-weight: 600; text-decoration: none; }
    .bl-breadcrumb a:hover { color: #1e3a8a; }
    .bl-breadcrumb .sep { color: #c3cfe8; font-size: .65rem; margin: 0 5px; }
    .bl-breadcrumb .cur { color: #6b7280; font-size: .75rem; }

    /* Article Hero */
    .bl-art-hero {
        background: #2563eb;
        padding: 36px 0 28px; position: relative; overflow: hidden;
    }
    .bl-dot-grid {
        position: absolute; inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,.10) 1px, transparent 1px);
        background-size: 36px 36px; pointer-events: none;
    }
    .bl-art-cat {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(255,255,255,.15); color: #fff;
        padding: 5px 13px; border-radius: 100px; font-size: .7rem; font-weight: 700;
        margin-bottom: 14px;
    }

    /* Share buttons */
    .bl-share-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 8px; font-size: .72rem; font-weight: 600;
        border: none; cursor: pointer; color: #fff; transition: opacity .18s;
    }
    .bl-share-btn:hover { opacity: .85; }
    .bl-share-fb  { background: #1877f2; }
    .bl-share-tw  { background: #1da1f2; }
    .bl-share-li  { background: #0a66c2; }
    .bl-share-wa  { background: #25d366; }

    /* Share — fixed rail on the left, vertically centered (desktop) */
    .bl-share-rail {
        position: fixed; left: 18px; top: 50%; transform: translateY(-50%);
        z-index: 40;
        display: flex; flex-direction: column; align-items: center; gap: 10px;
        background: #fff; border: 1px solid #eef2fb; border-radius: 14px;
        padding: 14px 10px;
        box-shadow: 0 8px 28px rgba(15,23,42,.08);
    }
    .bl-share-rail-label {
        font-size: .6rem; font-weight: 800; color: #9ca3af;
        text-transform: uppercase; letter-spacing: .06em; margin-bottom: 2px;
    }
    .bl-share-rail .bl-share-btn {
        width: 40px; height: 40px; padding: 0; border-radius: 10px;
        justify-content: center; font-size: 0; gap: 0;
    }
    .bl-share-rail .bl-share-btn i { font-size: .92rem; }
    @media (max-width: 1023px) {
        .bl-share-rail {
            position: static; transform: none; left: auto; top: auto;
            flex-direction: row; flex-wrap: wrap; justify-content: center;
            width: fit-content; margin: 20px auto 0; box-shadow: none;
            border: none; background: transparent; padding: 0;
        }
        .bl-share-rail-label {
            width: 100%; text-align: center; margin-bottom: 6px;
        }
        .bl-share-rail .bl-share-btn {
            width: auto; height: auto; padding: 6px 14px; border-radius: 8px;
            font-size: .72rem;
        }
        .bl-share-rail .bl-share-btn i { font-size: .8rem; }
    }

    /* Google Preferred Sources — end of article */
    .bl-preferred-source {
        display: flex; flex-direction: column; align-items: center; gap: 14px;
        text-align: center; margin-top: 36px;
        background: #fff; border: 1px solid #dde6f7; border-radius: 18px;
        padding: 34px 24px 30px; position: relative; overflow: hidden;
        box-shadow: 0 10px 34px rgba(37,99,235,.08), 0 1px 4px rgba(37,99,235,.04);
    }
    .bl-preferred-source::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: #2563eb;
    }
    .bl-preferred-source-icon {
        width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0;
        background: #eff6ff; display: flex; align-items: center; justify-content: center;
    }
    .bl-preferred-source-icon i { color: #2563eb; font-size: 1.15rem; }
    .bl-preferred-source-label {
        font-size: .92rem; font-weight: 700; color: #111827; line-height: 1.6;
        max-width: 420px; text-align: center; margin: 0;
    }
    /* Google renders this as an absolutely-positioned cross-origin iframe that fills
       whatever width it's given — the only way to visually center the button inside
       is to shrink the wrapper itself down to the button's natural size, then center
       the wrapper. !important is required since Google's script sets inline width:100%. */
    .bl-preferred-source [google-add-preferred-source-btn] {
        width: 260px !important; max-width: 100%;
        margin: 0 auto !important; overflow: hidden;
    }

    /* Google Preferred Sources — 30% scroll modal */
    .bl-ps-overlay {
        position: fixed; inset: 0; z-index: 1000;
        background: rgba(15,23,42,.45);
        display: flex; align-items: center; justify-content: center;
        padding: 20px;
        opacity: 0; transition: opacity .25s ease;
    }
    .bl-ps-overlay[hidden] { display: none; }
    .bl-ps-overlay.is-visible { opacity: 1; }
    .bl-ps-modal {
        position: relative; width: 100%; max-width: 400px;
        background: #fff; border: 1px solid #dde6f7; border-radius: 18px;
        padding: 32px 28px 28px;
        box-shadow: 0 24px 64px rgba(15,23,42,.20), 0 1px 4px rgba(15,23,42,.06);
        text-align: center;
        transform: translateY(10px) scale(.97); opacity: 0;
        transition: transform .25s ease, opacity .25s ease;
    }
    .bl-ps-overlay.is-visible .bl-ps-modal { transform: translateY(0) scale(1); opacity: 1; }
    .bl-ps-close {
        position: absolute; top: 12px; right: 12px;
        width: 30px; height: 30px; border-radius: 50%;
        background: #f8faff; border: 1px solid #eef2fb; color: #6b7280;
        display: flex; align-items: center; justify-content: center;
        font-size: .8rem; cursor: pointer; transition: background .18s, color .18s;
    }
    .bl-ps-close:hover { background: #eff6ff; color: #2563eb; }
    .bl-ps-close:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
    .bl-ps-title { font-size: 1.15rem; font-weight: 900; color: #111827; margin: 4px 0 10px; }
    .bl-ps-desc { font-size: .82rem; color: #6b7280; line-height: 1.6; margin: 0 0 18px; }
    /* Google renders this as an absolutely-positioned cross-origin iframe that fills
       whatever width it's given — shrinking the wrapper to the button's natural size
       and centering the wrapper is the only way to visually center it. */
    .bl-ps-modal [google-add-preferred-source-btn] {
        width: 260px !important; max-width: 100%;
        margin: 0 auto !important; overflow: hidden;
    }
    @media (max-width: 480px) {
        .bl-ps-modal { padding: 26px 20px 22px; border-radius: 16px; }
        .bl-ps-title { font-size: 1.05rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .bl-ps-overlay, .bl-ps-modal { transition: none; }
    }

    /* Article body */
    .bl-feat-img {
        border-radius: 14px; box-shadow: 0 8px 32px rgba(37,99,235,.10);
        margin-bottom: 32px; width: 100%; height: auto; display: block;
    }
    .bl-excerpt {
        font-size: .95rem; font-weight: 600; color: #1e3a8a;
        border-left: 3px solid #2563eb; padding-left: 16px; margin-bottom: 24px;
        line-height: 1.65;
    }
    .bl-prose { font-size: .88rem; line-height: 1.8; color: #374151; }
    .bl-prose h2 { color: #111827; font-weight: 800; font-size: 1.5em; margin: 1.4em 0 .6em; }
    .bl-prose h3 { color: #111827; font-weight: 800; font-size: 1.25em; margin: 1.2em 0 .5em; }
    .bl-prose h4 { color: #111827; font-weight: 700; font-size: 1.1em; margin: 1em 0 .4em; }
    .bl-prose a { color: #2563eb; }
    .bl-prose blockquote {
        border-left: 3px solid #2563eb; padding-left: 16px;
        color: #6b7280; font-style: italic; margin: 1.2em 0;
    }
    .bl-prose code {
        background: #f0f5ff; color: #1e3a8a; padding: 2px 6px;
        border-radius: 4px; font-size: .82rem;
    }
    .bl-prose ul, .bl-prose ol { 
        margin: 1.2em 0; 
        padding-left: 2.5em; 
        list-style-position: outside !important;
        display: block !important;
    }
    .bl-prose ul { 
        list-style-type: disc !important; 
    }
    .bl-prose ol { 
        list-style-type: decimal !important; 
    }
    .bl-prose ul li, .bl-prose ol li { 
        margin-bottom: 0.75em; 
        line-height: 1.6; 
        display: list-item !important;
        text-indent: 0 !important;
        text-align: left !important;
        color: #374151;
    }
    .bl-prose ul ul, .bl-prose ol ol, .bl-prose ul ol, .bl-prose ol ul { 
        margin: 0.5em 0 0.5em 2em; 
        padding-left: 2em;
        display: block !important;
    }
    .bl-prose table { width: 100%; border-collapse: collapse; margin: 1.5em 0; border: 1px solid #ddd; }
    .bl-prose table th { background: #f8faff; border: 1px solid #ddd; padding: 0.75em; text-align: left; font-weight: 700; color: #1e3a8a; }
    .bl-prose table td { border: 1px solid #ddd; padding: 0.75em; }
    .bl-prose table tr:nth-child(even) { background: #fafbff; }
    .bl-prose p { margin-bottom: 1em; }

    /* CTA box */
    .bl-cta {
        background: #2563eb;
        border-radius: 16px; padding: 36px 28px; text-align: center; position: relative; overflow: hidden;
    }
    .bl-cta-stat-val { font-size: 1.1rem; font-weight: 800; color: #fbbf24; }
    .bl-cta-stat-label { font-size: .7rem; color: rgba(255,255,255,.7); }

    /* Comments */
    .bl-comment {
        background: #fff; border: 1px solid #e5e9f5; border-radius: 12px; padding: 16px;
    }
    .bl-comment-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
    .bl-comment-name { font-weight: 700; color: #111827; font-size: .82rem; }
    .bl-comment-date { color: #9ca3af; font-size: .68rem; }
    .bl-comment-text { font-size: .78rem; color: #374151; line-height: 1.6; margin-top: 6px; }

    /* Related cards */
    .bl-rel-card {
        background: #fff; border: 1px solid #e5e9f5; border-radius: 14px;
        box-shadow: 0 4px 20px rgba(37,99,235,.06); overflow: hidden;
        transition: transform .22s, box-shadow .22s, border-color .22s;
        position: relative; display: flex; flex-direction: column;
    }
    .bl-rel-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: #2563eb;
        border-radius: 14px 14px 0 0; opacity: 0; transition: opacity .22s;
    }
    .bl-rel-card:hover { transform: translateY(-4px); box-shadow: 0 16px 48px rgba(37,99,235,.12); border-color: #c7d8fd; }
    .bl-rel-card:hover::before { opacity: 1; }
    .bl-rel-img { width: 100%; height: 160px; object-fit: cover; display: block; }
    .bl-rel-body { padding: 14px 16px 16px; flex: 1; display: flex; flex-direction: column; }
    .bl-rel-cat { font-size: .64rem; font-weight: 700; color: #1e3a8a; margin-bottom: 6px; text-transform: uppercase; letter-spacing: .04em; }
    .bl-rel-title { font-size: .82rem; font-weight: 800; color: #111827; margin-bottom: 6px; line-height: 1.4; flex: 1; }
    .bl-rel-title a { color: inherit; text-decoration: none; }
    .bl-rel-title a:hover { color: #2563eb; }
    .bl-rel-excerpt { font-size: .72rem; color: #6b7280; margin-bottom: 10px; line-height: 1.5; }
    .bl-rel-footer { display: flex; align-items: center; justify-content: space-between; }
    .bl-rel-time { font-size: .68rem; color: #9ca3af; }
    .bl-more-link {
        color: #2563eb; font-weight: 700; font-size: .74rem; text-decoration: none;
        display: inline-flex; align-items: center; gap: 4px; transition: transform .18s;
    }
    .bl-more-link:hover { transform: translateX(2px); color: #1e3a8a; }

    /* Newsletter */
    .bl-newsletter {
        background: #2563eb;
        border-radius: 18px; padding: 40px 32px; max-width: 42rem;
        margin: 0 auto 52px; text-align: center;
    }
    .bl-nl-input {
        flex: 1; background: #fff; border: none; border-radius: 9px;
        padding: 10px 16px; font-size: .82rem; color: #374151; outline: none;
    }
    .bl-nl-btn {
        background: #fff; color: #1e3a8a; border: none; border-radius: 9px;
        padding: 10px 22px; font-weight: 800; font-size: .82rem; cursor: pointer;
        transition: background .18s; white-space: nowrap;
    }
    .bl-nl-btn:hover { background: #eff6ff; }

    /* Related grid */
    .bl-rel-grid { display: grid; grid-template-columns: 1fr; gap: 20px; }
    @media (min-width: 768px)  { .bl-rel-grid { grid-template-columns: repeat(2,1fr); } }
    @media (min-width: 1024px) { .bl-rel-grid { grid-template-columns: repeat(3,1fr); } }

    /* ── Table of Contents ── */
    .bl-article-layout { display: flex; gap: 36px; align-items: flex-start; }
    .bl-article-content { flex: 1; min-width: 0; }

    /*
     * Sticky behaviour for the TOC is managed in JS (see script below) instead of
     * relying purely on `position: sticky`. This guarantees the sidebar tracks the
     * scroll all the way to the bottom of the article regardless of any ancestor
     * layout quirks, and pins it to the bottom of the article once its own content
     * runs out of room.
     */
    /* Reserved-space column: stays in the flex flow at all times (so the content
       column never reflows) while the sidebar inside it switches positioning. */
    .bl-toc-col {
        width: 252px; flex-shrink: 0; align-self: stretch;
        position: relative; display: none;
    }
    @media (min-width: 1024px) { .bl-toc-col { display: block; } }

    .bl-toc-sidebar {
        width: 252px;
        scrollbar-width: thin; scrollbar-color: #c3d4f7 transparent;
    }
    .bl-toc-sidebar.bl-toc-fixed {
        position: fixed; top: var(--bl-toc-offset, 90px);
        max-height: calc(100vh - var(--bl-toc-offset, 90px) - 20px);
        overflow-y: auto;
    }
    .bl-toc-sidebar.bl-toc-bottom {
        position: absolute; left: 0; bottom: 0; top: auto;
        max-height: none; overflow-y: visible;
    }

    .bl-toc-box {
        background: #fff;
        border: 1px solid #dde6f7;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 28px rgba(37,99,235,.09), 0 1px 4px rgba(37,99,235,.05);
    }

    /* Header */
    .bl-toc-header {
        background: #2563eb;
        padding: 13px 15px;
        display: flex; align-items: center; gap: 10px;
    }
    .bl-toc-header-icon {
        width: 32px; height: 32px; flex-shrink: 0;
        background: rgba(255,255,255,.15); border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: .8rem;
    }
    .bl-toc-header-title { font-size: .76rem; font-weight: 800; color: #fff; letter-spacing: .02em; }
    .bl-toc-header-sub   { font-size: .61rem; color: rgba(255,255,255,.6); margin-top: 1px; }

    /* Reading progress bar */
    .bl-toc-progress-wrap { height: 3px; background: #eef2ff; }
    .bl-toc-progress-fill {
        height: 100%;
        background: #2563eb;
        width: 0%; transition: width .25s ease;
    }

    /* Nav */
    .bl-toc-nav { padding: 10px 10px 6px; display: flex; flex-direction: column; gap: 1px; }

    .bl-toc-link {
        display: flex; align-items: flex-start; gap: 8px;
        font-size: .74rem; color: #4b5563;
        text-decoration: none; padding: 6px 8px;
        border-radius: 8px; transition: all .18s; line-height: 1.4;
    }
    .bl-toc-dot {
        width: 6px; height: 6px; border-radius: 50%;
        background: #cbd5e1; margin-top: 5px; flex-shrink: 0;
        transition: background .18s, transform .18s;
    }
    .bl-toc-link:hover                   { background: #eff6ff; color: #2563eb; }
    .bl-toc-link:hover .bl-toc-dot       { background: #93c5fd; transform: scale(1.35); }
    .bl-toc-link.active                  { background: #eff6ff; color: #1d4ed8; font-weight: 700; }
    .bl-toc-link.active .bl-toc-dot      { background: #2563eb; transform: scale(1.5); box-shadow: 0 0 0 3px rgba(37,99,235,.18); }

    /* h3 sub-items */
    .bl-toc-link.h3 { padding-left: 18px; font-size: .7rem; color: #6b7280; }
    .bl-toc-link.h3 .bl-toc-dot          { width: 4px; height: 4px; background: #e2e8f0; margin-top: 6px; }
    .bl-toc-link.h3:hover                { color: #2563eb; }
    .bl-toc-link.h3.active               { color: #2563eb; }
    .bl-toc-link.h3.active .bl-toc-dot   { background: #93c5fd; box-shadow: none; transform: scale(1.3); }

    /* Footer */
    .bl-toc-footer {
        padding: 8px 15px 11px;
        border-top: 1px solid #f0f4ff;
        display: flex; align-items: center; justify-content: space-between;
    }
    .bl-toc-read-label { font-size: .65rem; color: #9ca3af; }
    .bl-toc-read-pct   { font-size: .72rem; font-weight: 800; color: #2563eb; }

    .bl-toc-empty { font-size: .72rem; color: #9ca3af; font-style: italic; padding: 4px 8px; }
</style>

<!-- Breadcrumb -->
<section class="bl-breadcrumb">
    <div class="max-w-6xl mx-auto px-4">
        <nav class="flex items-center flex-wrap">
            <a href="{{ route('home') }}">Home</a>
            <i class="fas fa-chevron-right sep"></i>
            <a href="{{ route('blog') }}">Blog</a>
            <i class="fas fa-chevron-right sep"></i>
            <span class="cur"><?= isset($post) ? substr($post->title, 0, 50) . '...' : 'Article' ?></span>
        </nav>
    </div>
</section>

<!-- Article Hero -->
<section class="bl-art-hero">
    <div class="bl-dot-grid"></div>
    <div class="max-w-4xl mx-auto px-4 text-center" style="position:relative;z-index:1;">

        <div class="bl-art-cat">
            <i class="fas fa-tag"></i>
            <?= isset($post) ? ($post->category->name ?? 'General') : 'Article Category' ?>
        </div>

        <h1 class="text-2xl md:text-3xl font-extrabold text-white mb-5 leading-tight">
            <?= isset($post) ? $post->title : 'Article Title' ?>
        </h1>

        <!-- Author & Meta -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-5">
            <div class="flex items-center gap-2">
                <img src="{{ asset('public/assets/images/team/ali-hasan-seo.png') }}"
                     alt="<?= isset($post) ? ($post->author?->full_name ?? 'Author') : 'Author' ?>"
                     class="w-9 h-9 rounded-full object-cover" style="border:2px solid rgba(255,255,255,.4);">
                <div class="text-left">
                    <div class="font-bold text-white text-xs"><?= isset($post) ? ($post->author?->full_name ?? 'Travelbookingpanel Team') : 'Author Name' ?></div>
                    <div class="text-xs" style="color:rgba(255,255,255,.7);"><?= isset($post) ? ($post->author?->title ?? 'Content Writer') : 'Content Writer' ?></div>
                </div>
            </div>
            <div class="hidden sm:block w-px h-6" style="background:rgba(255,255,255,.2);"></div>
            <div class="flex items-center gap-3 text-xs" style="color:rgba(255,255,255,.7);">
                <span><i class="fas fa-calendar mr-1"></i><?= isset($post) ? date('M d, Y', strtotime($post->published_at)) : 'Publication Date' ?></span>
                <span><i class="fas fa-clock mr-1"></i><?= isset($post) ? ($post->read_time ?? '5') : '5' ?> min</span>
                <span><i class="fas fa-eye mr-1"></i><?= isset($post) ? ($post->views_count ?? 0) : 0 ?> views</span>
            </div>
        </div>

        @once
            <script async src="https://news.google.com/swg/js/v1/publisher.js"></script>
        @endonce
    </div>
</section>

<!-- Share — fixed left rail on desktop, inline row on mobile -->
<div class="bl-share-rail">
    <div class="bl-share-rail-label">Share</div>
    <button onclick="shareArticle('facebook')" class="bl-share-btn bl-share-fb" aria-label="Share on Facebook">
        <i class="fab fa-facebook-f"></i>Share
    </button>
    <button onclick="shareArticle('twitter')" class="bl-share-btn bl-share-tw" aria-label="Share on X (Twitter)">
        <i class="fab fa-twitter"></i>Tweet
    </button>
    <button onclick="shareArticle('linkedin')" class="bl-share-btn bl-share-li" aria-label="Share on LinkedIn">
        <i class="fab fa-linkedin-in"></i>Share
    </button>
    <button onclick="shareArticle('whatsapp')" class="bl-share-btn bl-share-wa" aria-label="Share on WhatsApp">
        <i class="fab fa-whatsapp"></i>WhatsApp
    </button>
</div>

<!-- Article Body -->
<section class="py-10 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="bl-article-layout">

            <!-- TOC Sidebar -->
            <div class="bl-toc-col">
                <aside id="toc-sidebar" class="bl-toc-sidebar">
                    <div class="bl-toc-box">
                        <!-- Header -->
                        <div class="bl-toc-header">
                            <div class="bl-toc-header-icon">
                                <i class="fas fa-list-ul"></i>
                            </div>
                            <div>
                                <div class="bl-toc-header-title">Table of Contents</div>
                                <div class="bl-toc-header-sub">Jump to any section</div>
                            </div>
                        </div>
                        <!-- Reading progress bar -->
                        <div class="bl-toc-progress-wrap">
                            <div class="bl-toc-progress-fill" id="toc-progress"></div>
                        </div>
                        <!-- Nav links (auto-filled by JS) -->
                        <nav id="toc-nav" class="bl-toc-nav">
                            <span class="bl-toc-empty">Loading...</span>
                        </nav>
                        <!-- Footer -->
                        <div class="bl-toc-footer">
                            <span class="bl-toc-read-label"><i class="fas fa-book-open mr-1"></i>Article read</span>
                            <span class="bl-toc-read-pct" id="toc-read-pct">0%</span>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Article Content -->
            <div class="bl-article-content">

            <!-- Featured Image -->
            <?php if(isset($post) && $post->featured_image): ?>
            <img src="<?= asset('public/' . $post->featured_image) ?>"
                 alt="<?= $post->title ?>"
                 class="bl-feat-img">
            <?php endif; ?>

            <article>
                <!-- Excerpt -->
                <?php if(isset($post) && $post->excerpt): ?>
                <p class="bl-excerpt">{{ $post->excerpt }}</p>
                <?php endif; ?>

                <!-- Main Content -->
                <div class="bl-prose">
                    <?php if(isset($post)): ?>
                        {!! $post->content !!}
                    <?php else: ?>
                        <p>Article content will be displayed here...</p>
                    <?php endif; ?>
                </div>

                <!-- Tags -->
                <?php if(isset($post) && isset($post->tags) && count($post->tags) > 0): ?>
                <div class="mt-8 pt-6" style="border-top:1px solid #e5e9f5;">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach($post->tags as $tag): ?>
                        <span class="fp-badge">#<?= $tag->name ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Google Preferred Sources -->
                <div class="bl-preferred-source">
                    <div class="bl-preferred-source-icon"><i class="fas fa-bookmark"></i></div>
                    <p class="bl-preferred-source-label">Want to see more from TravelBookingPanel? Add us as a preferred source in Google.</p>
                    <div google-add-preferred-source-btn data-theme="light" data-lang="en"></div>
                </div>
                
                <!-- In-article CTA -->
                <section id="pricing" class="bl-cta mt-10">
                    <div class="absolute top-3 left-4 opacity-15 pointer-events-none">
                        <i class="fas fa-plane text-white text-xl"></i>
                    </div>
                    <div class="absolute top-6 right-6 opacity-10 pointer-events-none">
                        <i class="fas fa-globe text-white text-2xl"></i>
                    </div>
                    <div class="relative z-10">
                        <div class="mb-3">
                            <span class="inline-block bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow">
                                🚀 ONE-TIME PAYMENT — NO SUBSCRIPTIONS
                            </span>
                        </div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-white mb-2">Own Your Travel Platform. Forever.</h2>
                        <p class="text-xs md:text-sm mb-6" style="color:rgba(255,255,255,.82);">
                            Buy once, own forever. Full source code · No monthly fees · No hidden charges.
                        </p>

                        <!-- 3 Plan Tiles -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 max-w-2xl mx-auto mb-6">
                            <!-- Launch Suite -->
                            <div style="background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.18);border-radius:12px;padding:16px 12px;text-align:center;">
                                <div style="font-size:.6rem;font-weight:700;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">
                                    <i class="fas fa-rocket mr-1"></i>Starter
                                </div>
                                <div style="font-size:.82rem;font-weight:800;color:#fff;margin-bottom:2px;">Launch Suite</div>
                                <div style="font-size:1.4rem;font-weight:900;color:#fbbf24;line-height:1.1;">$1,599</div>
                                <div style="font-size:.6rem;color:rgba(255,255,255,.55);margin-bottom:10px;">one-time</div>
                                <a href="https://wa.me/923207560200?text=Hi! I'm interested in the Launch Suite plan ($1,599) for TravelBookingPanel." target="_blank"
                                   style="display:inline-flex;align-items:center;gap:4px;background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);padding:5px 12px;border-radius:7px;font-size:.68rem;font-weight:700;text-decoration:none;transition:background .18s;">
                                    <i class="fab fa-whatsapp" style="color:#4ade80;"></i>Get Now
                                </a>
                            </div>

                            <!-- Agency Pro (Most Popular) -->
                            <div style="background:rgba(255,255,255,.18);border:2px solid rgba(255,255,255,.5);border-radius:12px;padding:16px 12px;text-align:center;position:relative;">
                                <div style="position:absolute;top:-10px;left:50%;transform:translateX(-50%);background:#f59e0b;color:#fff;padding:2px 10px;border-radius:100px;font-size:.58rem;font-weight:800;white-space:nowrap;">
                                    ⭐ Most Popular
                                </div>
                                <div style="font-size:.6rem;font-weight:700;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;margin-top:4px;">
                                    <i class="fas fa-building mr-1"></i>Professional
                                </div>
                                <div style="font-size:.82rem;font-weight:800;color:#fff;margin-bottom:2px;">Agency Pro</div>
                                <div style="font-size:1.4rem;font-weight:900;color:#fbbf24;line-height:1.1;">$2,999</div>
                                <div style="font-size:.6rem;color:rgba(255,255,255,.55);margin-bottom:10px;">one-time</div>
                                <a href="https://wa.me/923207560200?text=Hi! I'm interested in the Agency Pro plan ($2,999) for TravelBookingPanel." target="_blank"
                                   style="display:inline-flex;align-items:center;gap:4px;background:#fff;color:#1e3a8a;padding:5px 12px;border-radius:7px;font-size:.68rem;font-weight:800;text-decoration:none;">
                                    <i class="fab fa-whatsapp" style="color:#22c55e;"></i>Get Now
                                </a>
                            </div>

                            <!-- Enterprise Plus -->
                            <div style="background:rgba(255,255,255,.10);border:1px solid rgba(255,255,255,.18);border-radius:12px;padding:16px 12px;text-align:center;">
                                <div style="font-size:.6rem;font-weight:700;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px;">
                                    <i class="fas fa-crown mr-1"></i>Enterprise
                                </div>
                                <div style="font-size:.82rem;font-weight:800;color:#fff;margin-bottom:2px;">Enterprise Plus</div>
                                <div style="font-size:1.4rem;font-weight:900;color:#fbbf24;line-height:1.1;">$4,999</div>
                                <div style="font-size:.6rem;color:rgba(255,255,255,.55);margin-bottom:10px;">one-time</div>
                                <a href="https://wa.me/923207560200?text=Hi! I'm interested in the Enterprise Plus plan for TravelBookingPanel." target="_blank"
                                   style="display:inline-flex;align-items:center;gap:4px;background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);padding:5px 12px;border-radius:7px;font-size:.68rem;font-weight:700;text-decoration:none;">
                                    <i class="fab fa-whatsapp" style="color:#4ade80;"></i>Contact Sales
                                </a>
                            </div>
                        </div>

                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-white text-blue-700 px-5 py-2 rounded-xl font-bold text-sm shadow hover:bg-blue-50 transition-all">
                            <i class="fas fa-layer-group"></i>View All Plans &amp; Features
                        </a>

                        <hr class="my-5" style="border-color:rgba(255,255,255,.12);">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-lg mx-auto text-xs">
                            <div class="text-center">
                                <div class="bl-cta-stat-val">6+</div>
                                <div class="bl-cta-stat-label">Yrs Experience</div>
                            </div>
                            <div class="text-center">
                                <div class="bl-cta-stat-val">15 Min</div>
                                <div class="bl-cta-stat-label">Deployment</div>
                            </div>
                            <div class="text-center">
                                <div class="bl-cta-stat-val">24/7</div>
                                <div class="bl-cta-stat-label">Support</div>
                            </div>
                            <div class="text-center">
                                <div class="bl-cta-stat-val">500+</div>
                                <div class="bl-cta-stat-label">Businesses</div>
                            </div>
                        </div>
                    </div>
                </section>

                
            </article>
            </div><!-- /bl-article-content -->
        </div><!-- /bl-article-layout -->
    </div>
</section>

<!-- Comments -->
<?php if(isset($post) && isset($post->comments) && count($post->comments) > 0): ?>
<section class="py-10" style="background:#f8faff;">
    <div class="max-w-3xl mx-auto px-4">
        <h2 class="text-lg font-extrabold text-gray-900 mb-6">
            Comments <span class="fp-grad-text">(<?= count($post->comments) ?>)</span>
        </h2>
        <div class="space-y-4">
            <?php foreach($post->comments as $comment): ?>
            <div class="bl-comment">
                <div class="flex items-start gap-3">
                    <img src="<?= $comment->author->avatar ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face' ?>"
                         alt="<?= $comment->author->name ?? 'User' ?>"
                         class="bl-comment-avatar">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="bl-comment-name"><?= $comment->author->name ?? 'Anonymous' ?></span>
                            <span class="bl-comment-date"><?= date('M d, Y', strtotime($comment->created_at)) ?></span>
                        </div>
                        <p class="bl-comment-text"><?= $comment->content ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Related Articles -->
<section class="py-10" style="background:#f8faff;">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-8">
            <span class="fp-badge mb-3" style="display:inline-flex;"><i class="fas fa-book-open"></i> Keep Reading</span>
            <h2 class="text-xl font-extrabold text-gray-900 mt-3 mb-1">Related Articles</h2>
            <p class="text-sm text-gray-400 max-w-xl mx-auto">Continue learning with these expert guides and industry insights</p>
        </div>

        <div class="bl-rel-grid">
            <?php if(isset($relatedPosts) && count($relatedPosts) > 0): ?>
                <?php foreach($relatedPosts as $relatedPost): ?>
                <article class="bl-rel-card">
                    <img src="<?= asset('public/' . $relatedPost->featured_image) ?>"
                         alt="<?= $relatedPost->title ?>"
                         class="bl-rel-img">
                    <div class="bl-rel-body">
                        <div class="bl-rel-cat"><?= $relatedPost->category->name ?? 'Article' ?></div>
                        <h3 class="bl-rel-title">
                            <a href="/<?= $relatedPost->slug ?>"><?= $relatedPost->title ?></a>
                        </h3>
                        <p class="bl-rel-excerpt"><?= substr($relatedPost->excerpt, 0, 100) ?>...</p>
                        <div class="bl-rel-footer">
                            <span class="bl-rel-time"><i class="fas fa-clock mr-1"></i><?= $relatedPost->read_time ?? '5' ?> min</span>
                            <a href="/<?= $relatedPost->slug ?>" class="bl-more-link">More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>

            <?php else: ?>
                <article class="bl-rel-card">
                    <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400&h=250&fit=crop" alt="Travel Trends" class="bl-rel-img">
                    <div class="bl-rel-body">
                        <div class="bl-rel-cat">Industry Trends</div>
                        <h3 class="bl-rel-title"><a href="#">Travel Industry Trends 2025</a></h3>
                        <p class="bl-rel-excerpt">Discover the top trends shaping the travel industry...</p>
                        <div class="bl-rel-footer">
                            <span class="bl-rel-time"><i class="fas fa-clock mr-1"></i>7 min</span>
                            <a href="#" class="bl-more-link">More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>

                <article class="bl-rel-card">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400&h=250&fit=crop" alt="GDS Comparison" class="bl-rel-img">
                    <div class="bl-rel-body">
                        <div class="bl-rel-cat">Technology</div>
                        <h3 class="bl-rel-title"><a href="#">Amadeus vs Sabre vs Travelport</a></h3>
                        <p class="bl-rel-excerpt">Choose the right Global Distribution System...</p>
                        <div class="bl-rel-footer">
                            <span class="bl-rel-time"><i class="fas fa-clock mr-1"></i>6 min</span>
                            <a href="#" class="bl-more-link">More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>

                <article class="bl-rel-card">
                    <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=400&h=250&fit=crop" alt="Revenue Strategies" class="bl-rel-img">
                    <div class="bl-rel-body">
                        <div class="bl-rel-cat">Business Tips</div>
                        <h3 class="bl-rel-title"><a href="#">10 Proven Strategies to Boost Revenue</a></h3>
                        <p class="bl-rel-excerpt">Learn actionable strategies to maximize your revenue...</p>
                        <div class="bl-rel-footer">
                            <span class="bl-rel-time"><i class="fas fa-clock mr-1"></i>4 min</span>
                            <a href="#" class="bl-more-link">More <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        </div>

        <!-- Back to Blog -->
        <div class="text-center mt-10">
            <a href="{{route('blog')}}" class="fp-btn-primary">
                <i class="fas fa-arrow-left"></i> Back to All Articles
            </a>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-8 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="bl-newsletter">
            <h2 class="text-lg font-extrabold text-white mb-2">Never Miss an Update!</h2>
            <p class="text-xs mb-5" style="color:rgba(255,255,255,.75);">
                Get the latest travel industry insights, business tips, and platform updates delivered to your inbox weekly.
            </p>
            <div class="max-w-sm mx-auto">
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="email" placeholder="Your email address" class="bl-nl-input">
                    <button class="bl-nl-btn">Subscribe</button>
                </div>
                <p class="text-xs mt-3" style="color:rgba(255,255,255,.55);">
                    <i class="fas fa-lock mr-1"></i>No spam • Join 5,000+ entrepreneurs
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Google Preferred Sources — 30% scroll modal -->
<div id="psModalOverlay" class="bl-ps-overlay" hidden>
    <div id="psModal" class="bl-ps-modal" role="dialog" aria-modal="true" aria-labelledby="psModalTitle">
        <button type="button" id="psModalClose" class="bl-ps-close" aria-label="Close">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
        <h2 id="psModalTitle" class="bl-ps-title">Enjoyed this guide?</h2>
        <p class="bl-ps-desc">Add TravelBookingPanel as a preferred source in Google to make it easier to discover our latest travel industry content.</p>
        <div google-add-preferred-source-btn data-theme="light" data-lang="en"></div>
    </div>
</div>

<script>
function shareArticle(platform) {
    var url = encodeURIComponent(window.location.href);
    var title = encodeURIComponent(document.title);
    var shareUrls = {
        facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + url,
        twitter: 'https://twitter.com/intent/tweet?url=' + url + '&text=' + title,
        linkedin: 'https://www.linkedin.com/sharing/share-offsite/?url=' + url,
        whatsapp: 'https://wa.me/?text=' + title + '%20' + url
    };
    var target = shareUrls[platform];
    if (!target) return;
    window.open(target, '_blank', 'noopener,noreferrer,width=600,height=500');
}

/* ===== Google Preferred Sources — 30% scroll-depth modal (once per session, per article) ===== */
(function () {
    // Scoped to the current article's URL so dismissing it on one post doesn't
    // silently disable it on every other blog post for the rest of the session.
    var STORAGE_KEY = 'preferredSourceModalShown:' + window.location.pathname;
    var TRIGGER_PERCENT = 30;

    var overlay = document.getElementById('psModalOverlay');
    var modal = document.getElementById('psModal');
    var closeBtn = document.getElementById('psModalClose');
    if (!overlay || !modal || !closeBtn) return;

    // Already shown this session, or nothing to scroll (short page) — never attach the listener.
    var alreadyShown;
    try { alreadyShown = sessionStorage.getItem(STORAGE_KEY) === '1'; } catch (e) { alreadyShown = false; }
    if (alreadyShown) return;

    var lastFocused = null;
    var ticking = false;

    function markShown() {
        try { sessionStorage.setItem(STORAGE_KEY, '1'); } catch (e) { /* private mode etc. — fail silently */ }
    }

    function openModal() {
        lastFocused = document.activeElement;
        overlay.hidden = false;
        // Force layout so the transition actually runs, then flip the visible class.
        requestAnimationFrame(function () {
            overlay.classList.add('is-visible');
        });
        document.addEventListener('keydown', onKeydown);
        closeBtn.focus();
    }

    function closeModal() {
        overlay.classList.remove('is-visible');
        document.removeEventListener('keydown', onKeydown);
        window.setTimeout(function () {
            overlay.hidden = true;
            if (lastFocused && typeof lastFocused.focus === 'function') lastFocused.focus();
        }, 250);
    }

    function onKeydown(e) {
        if (e.key === 'Escape' || e.key === 'Esc') {
            closeModal();
            return;
        }
        // Light focus trap: keep Tab cycling within the modal.
        if (e.key === 'Tab') {
            var focusable = modal.querySelectorAll('button, [href], [tabindex]:not([tabindex="-1"])');
            if (!focusable.length) return;
            var first = focusable[0], last = focusable[focusable.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault(); last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault(); first.focus();
            }
        }
    }

    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closeModal();
    });
    // Clicking the Google button itself: just record that the modal has done its job.
    modal.querySelector('[google-add-preferred-source-btn]')?.addEventListener('click', markShown);

    function scrollPercent() {
        var doc = document.documentElement;
        var scrollable = doc.scrollHeight - doc.clientHeight;
        if (scrollable <= 0) return 100;
        return (window.scrollY / scrollable) * 100;
    }

    function checkScroll() {
        ticking = false;
        if (scrollPercent() >= TRIGGER_PERCENT) {
            window.removeEventListener('scroll', onScroll);
            markShown();
            openModal();
        }
    }

    function onScroll() {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(checkScroll);
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
})();

document.addEventListener('DOMContentLoaded', function () {
    var prose      = document.querySelector('.bl-prose');
    var tocNav     = document.getElementById('toc-nav');
    var tocSidebar = document.getElementById('toc-sidebar');
    var progressFill = document.getElementById('toc-progress');
    var readPct    = document.getElementById('toc-read-pct');
    if (!prose || !tocNav) return;

    var headings = Array.from(prose.querySelectorAll('h2, h3'));

    if (headings.length === 0) {
        var tocCol0 = document.querySelector('.bl-toc-col');
        if (tocCol0) tocCol0.style.display = 'none';
        return;
    }

    tocNav.innerHTML = '';

    headings.forEach(function (heading, i) {
        if (!heading.id) {
            var slug = heading.textContent.trim().toLowerCase()
                .replace(/[^\w\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-').substring(0, 55);
            heading.id = 'toc-' + i + '-' + slug;
        }

        var link = document.createElement('a');
        link.href      = '#' + heading.id;
        link.className = 'bl-toc-link ' + heading.tagName.toLowerCase();

        // Dot indicator
        var dot = document.createElement('span');
        dot.className = 'bl-toc-dot';

        // Label
        var label = document.createElement('span');
        label.textContent = heading.textContent.trim();

        link.appendChild(dot);
        link.appendChild(label);

        link.addEventListener('click', function (e) {
            e.preventDefault();
            var el = document.getElementById(heading.id);
            if (!el) return;

            // Mark this link active immediately (don't wait for the observer,
            // which can race with the smooth-scroll animation and pick the
            // wrong heading, or briefly show none as active at all).
            tocNav.querySelectorAll('.bl-toc-link').forEach(function (l) { l.classList.remove('active'); });
            link.classList.add('active');
            suppressObserverUntil = Date.now() + 1200;

            var navEl = document.querySelector('.tbp-nav');
            var offset = (navEl ? navEl.offsetHeight : 70) + 20;
            var top = el.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({ top: top, behavior: 'smooth' });
        });
        tocNav.appendChild(link);
    });

    // Highlight active heading while scrolling (suppressed briefly right after
    // a TOC click so it doesn't fight the click-driven active state above).
    var suppressObserverUntil = 0;
    var allLinks = tocNav.querySelectorAll('.bl-toc-link');
    var observer = new IntersectionObserver(function (entries) {
        if (Date.now() < suppressObserverUntil) return;
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                allLinks.forEach(function (l) { l.classList.remove('active'); });
                var a = tocNav.querySelector('a[href="#' + entry.target.id + '"]');
                if (a) a.classList.add('active');
            }
        });
    }, { rootMargin: '-5% 0px -80% 0px', threshold: 0 });
    headings.forEach(function (h) { observer.observe(h); });

    // ── Manual sticky engine for the TOC sidebar ──
    // Tracks scroll position and pins the sidebar with `position: fixed` while
    // the article is in view, then switches it to `position: absolute; bottom: 0`
    // once its own bottom edge reaches the end of the article, so it never
    // disappears before the reader has scrolled through the whole post.
    var tocCol = document.querySelector('.bl-toc-col');
    if (tocSidebar && tocCol) {
        var mq = window.matchMedia('(min-width: 1024px)');
        var ticking = false;

        function resetSidebar() {
            tocSidebar.classList.remove('bl-toc-fixed', 'bl-toc-bottom');
            tocSidebar.style.left = '';
        }

        function updateSticky() {
            ticking = false;
            if (!mq.matches) { resetSidebar(); return; }

            var navEl = document.querySelector('.tbp-nav');
            var topOffset = (navEl ? navEl.offsetHeight : 70) + 20;
            document.documentElement.style.setProperty('--bl-toc-offset', topOffset + 'px');

            // .bl-toc-col spans the full article height (align-self: stretch), so
            // its own box is the reliable reference for both the "reached the
            // article" and "reached the end of the article" thresholds.
            var colRect = tocCol.getBoundingClientRect();
            var sidebarHeight = tocSidebar.offsetHeight;

            if (colRect.top > topOffset) {
                // Haven't reached the article yet — normal flow position.
                resetSidebar();
            } else if (colRect.bottom - sidebarHeight > topOffset) {
                // Actively scrolling through the article — pin to viewport.
                tocSidebar.classList.add('bl-toc-fixed');
                tocSidebar.classList.remove('bl-toc-bottom');
                tocSidebar.style.left = colRect.left + 'px';
            } else {
                // Reached the end of the article — pin to the bottom of the column.
                tocSidebar.classList.remove('bl-toc-fixed');
                tocSidebar.classList.add('bl-toc-bottom');
                tocSidebar.style.left = '';
            }
        }

        function onScrollOrResize() {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(updateSticky);
            }
        }

        window.addEventListener('scroll', onScrollOrResize, { passive: true });
        window.addEventListener('resize', onScrollOrResize);
        if (mq.addEventListener) mq.addEventListener('change', onScrollOrResize);
        updateSticky();
    }

    // Reading progress bar + percentage
    function updateProgress() {
        var rect  = prose.getBoundingClientRect();
        var total = prose.offsetHeight - window.innerHeight;
        var read  = Math.max(0, -rect.top);
        var pct   = total > 0 ? Math.min(100, Math.round((read / total) * 100)) : 0;
        if (progressFill) progressFill.style.width = pct + '%';
        if (readPct)      readPct.textContent = pct + '%';
    }
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
});
</script>

@endsection
