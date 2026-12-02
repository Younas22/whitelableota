import './bootstrap';
import {
    createIcons,
    ArrowRight, ArrowUpRight, Check, ChevronDown, Menu, X, Plane, Hotel, Map, MoonStar, FileCheck2,
    LayoutDashboard, Users, Briefcase, UserRound, Globe, Smartphone, Code2, Palette, Languages, Coins,
    Headset, Plug, Infinity as InfinityIcon, Wallet, ShieldCheck, Car, Ship, Sailboat, TrainFront, ParkingCircle,
    PlaneLanding, CreditCard, CardSim, Compass, Rocket, Settings2, Package, Search, Calendar, Star, TrendingUp,
    BarChart3, Bell, MapPin, Clock, Minus, Plus, Mail, Phone, MessageCircle,
    Building2, Sparkles, Layers, Wrench, CircleCheck, Send, Store, Link,
} from 'lucide';

const icons = {
    ArrowRight, ArrowUpRight, Check, ChevronDown, Menu, X, Plane, Hotel, Map, MoonStar, FileCheck2,
    LayoutDashboard, Users, Briefcase, UserRound, Globe, Smartphone, Code2, Palette, Languages, Coins,
    Headset, Plug, Infinity: InfinityIcon, Wallet, ShieldCheck, Car, Ship, Sailboat, TrainFront, ParkingCircle,
    PlaneLanding, CreditCard, CardSim, Compass, Rocket, Settings2, Package, Search, Calendar, Star, TrendingUp,
    BarChart3, Bell, MapPin, Clock, Minus, Plus, Mail, Phone, MessageCircle,
    Building2, Sparkles, Layers, Wrench, CircleCheck, Send, Store, Link,
};

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const desktopFx = finePointer && !reducedMotion && window.innerWidth >= 1024;

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons, attrs: { 'stroke-width': 1.75, 'aria-hidden': 'true' } });
    initHeader();
    initDropdowns();
    initDrawer();
    initReveal();
    initFaq();
    initTabs();
    initLoadMore();
    initTracking();
    initStickyCta();
    initArticle();
    initConsultForm();
    if (desktopFx) {
        initCursor();
        initMagnetic();
        initParallax();
        initTilt();
    }
});

/* Sticky header: border + shadow once the page scrolls */
function initHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;
    const update = () => header.toggleAttribute('data-scrolled', window.scrollY > 8);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

/* Desktop dropdown menus (click + hover, keyboard friendly) */
function initDropdowns() {
    const items = document.querySelectorAll('[data-dropdown]');
    const closeAll = (except) => items.forEach((item) => {
        if (item === except) return;
        item.querySelector('[data-dropdown-trigger]')?.setAttribute('aria-expanded', 'false');
        item.querySelector('[data-dropdown-menu]')?.setAttribute('data-open', 'false');
    });
    items.forEach((item) => {
        const trigger = item.querySelector('[data-dropdown-trigger]');
        const menu = item.querySelector('[data-dropdown-menu]');
        const set = (open) => {
            if (open) closeAll(item);
            trigger.setAttribute('aria-expanded', String(open));
            menu.setAttribute('data-open', String(open));
        };
        trigger.addEventListener('click', (e) => { e.preventDefault(); set(trigger.getAttribute('aria-expanded') !== 'true'); });
        if (finePointer) {
            let t;
            item.addEventListener('mouseenter', () => { clearTimeout(t); set(true); });
            item.addEventListener('mouseleave', () => { t = setTimeout(() => set(false), 120); });
        }
        item.addEventListener('keydown', (e) => { if (e.key === 'Escape') { set(false); trigger.focus(); } });
        item.addEventListener('focusout', (e) => { if (!item.contains(e.relatedTarget)) set(false); });
    });
    document.addEventListener('click', (e) => { if (!e.target.closest('[data-dropdown]')) closeAll(); });
}

/* Mobile navigation drawer */
function initDrawer() {
    const drawer = document.querySelector('[data-drawer]');
    if (!drawer) return;
    const openers = document.querySelectorAll('[data-drawer-open]');
    const closers = drawer.querySelectorAll('[data-drawer-close]');
    const set = (open) => {
        drawer.setAttribute('data-open', String(open));
        drawer.toggleAttribute('inert', !open);
        document.documentElement.classList.toggle('overflow-hidden', open);
        openers.forEach((b) => b.setAttribute('aria-expanded', String(open)));
        if (open) drawer.querySelector('[data-drawer-close]')?.focus();
    };
    openers.forEach((b) => b.addEventListener('click', () => set(true)));
    closers.forEach((b) => b.addEventListener('click', () => set(false)));
    drawer.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => set(false)));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && drawer.getAttribute('data-open') === 'true') set(false); });
    window.addEventListener('resize', () => { if (window.innerWidth >= 1024) set(false); });
}

/* Scroll reveal with stagger */
function initReveal() {
    const els = document.querySelectorAll('[data-reveal]');
    if (!els.length || reducedMotion || !('IntersectionObserver' in window)) return;
    document.documentElement.classList.add('js-motion');
    document.querySelectorAll('[data-stagger]').forEach((group) => {
        group.querySelectorAll(':scope > [data-reveal]').forEach((el, i) => el.style.setProperty('--reveal-delay', `${i * 80}ms`));
    });
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    els.forEach((el) => io.observe(el));
}

/* FAQ accordion */
function initFaq() {
    document.querySelectorAll('[data-faq-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const open = btn.getAttribute('aria-expanded') === 'true';
            btn.closest('[data-faq]')?.querySelectorAll('[data-faq-trigger]').forEach((b) => b.setAttribute('aria-expanded', 'false'));
            btn.setAttribute('aria-expanded', String(!open));
        });
    });
}

/* Consultation form → existing contact endpoint (stored in Admin → Contact Messages) */
function initConsultForm() {
    document.querySelectorAll('[data-consult-form]').forEach(initForm);
}

/* Validated AJAX form → contact endpoint. Only rules for fields present in the form apply. */
function initForm(form) {
    const status = form.querySelector('[data-form-status]');
    const button = form.querySelector('button[type="submit"]');
    const rules = {
        name: (v) => (v.trim().length >= 2 ? '' : 'Please enter your full name.'),
        email: (v) => (/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) ? '' : 'Please enter a valid business email.'),
        country: (v) => (v.trim() ? '' : 'Please tell us your country.'),
        business_type: (v) => (v ? '' : 'Please choose your business type.'),
        package: (v) => (v ? '' : 'Please choose a package.'),
        subject: (v) => (v.trim().length >= 3 ? '' : 'Please add a short subject.'),
        message: (v) => (v.trim().length >= 10 ? '' : 'Please write a message of at least 10 characters.'),
    };
    Object.keys(rules).forEach((k) => { if (!form.elements[k]) delete rules[k]; });
    const showError = (name, msg) => {
        const input = form.elements[name];
        const err = form.querySelector(`[data-error-for="${name}"]`);
        if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
        if (err) err.textContent = msg;
    };
    const validate = () => {
        let first = null;
        Object.entries(rules).forEach(([name, rule]) => {
            const msg = rule(form.elements[name]?.value ?? '');
            showError(name, msg);
            if (msg && !first) first = form.elements[name];
        });
        return first;
    };
    Object.keys(rules).forEach((name) => {
        form.elements[name]?.addEventListener('blur', (e) => {
            if (e.target.value) showError(name, rules[name](e.target.value));
        });
    });

    // Preselect the package when a pricing CTA links here (?package=…)
    document.querySelectorAll('[data-choose-package]').forEach((a) => {
        a.addEventListener('click', () => {
            const select = form.elements.package;
            if (select) { select.value = a.dataset.choosePackage; showError('package', ''); }
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        status.textContent = '';
        status.dataset.state = '';
        const invalid = validate();
        if (invalid) { invalid.focus(); return; }

        button.setAttribute('data-loading', '');
        button.disabled = true;
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok && data.success) {
                trackLead(form, data);
                form.reset();
                status.dataset.state = 'success';
                status.textContent = form.dataset.success || 'Thank you! An OTA expert will contact you within one business day.';
            } else {
                if (data.errors) Object.entries(data.errors).forEach(([k, v]) => showError(k, v[0]));
                status.dataset.state = 'error';
                status.textContent = data.message && !data.success && !data.errors ? data.message : 'Please check the highlighted fields and try again.';
            }
        } catch {
            status.dataset.state = 'error';
            status.textContent = 'Something went wrong. Please try again or email us.';
        } finally {
            button.removeAttribute('data-loading');
            button.disabled = false;
        }
    });
}

/* Subtle cursor accent that follows the pointer (normal cursor stays visible) */
function initCursor() {
    const dot = document.createElement('div');
    dot.className = 'cursor-dot';
    dot.setAttribute('aria-hidden', 'true');
    document.body.appendChild(dot);
    let x = 0, y = 0, cx = 0, cy = 0, raf = null;
    const loop = () => {
        cx += (x - cx) * 0.2;
        cy += (y - cy) * 0.2;
        dot.style.transform = `translate3d(${cx}px, ${cy}px, 0)`;
        raf = Math.abs(x - cx) + Math.abs(y - cy) > 0.3 ? requestAnimationFrame(loop) : null;
    };
    document.addEventListener('pointermove', (e) => {
        x = e.clientX; y = e.clientY;
        dot.classList.add('is-active');
        dot.classList.toggle('is-hover', !!e.target.closest('a, button, [data-tilt], summary, select, input, textarea'));
        if (!raf) raf = requestAnimationFrame(loop);
    }, { passive: true });
    document.addEventListener('pointerleave', () => dot.classList.remove('is-active'));
}

/* Magnetic primary CTAs */
function initMagnetic() {
    document.querySelectorAll('[data-magnetic]').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            const dx = (e.clientX - (r.left + r.width / 2)) * 0.18;
            const dy = (e.clientY - (r.top + r.height / 2)) * 0.28;
            el.style.transform = `translate(${dx}px, ${dy}px)`;
        });
        el.addEventListener('pointerleave', () => { el.style.transform = ''; });
    });
}

/* Pointer parallax for layered product mockups */
function initParallax() {
    document.querySelectorAll('[data-parallax]').forEach((scene) => {
        const layers = scene.querySelectorAll('[data-depth]');
        scene.addEventListener('pointermove', (e) => {
            const r = scene.getBoundingClientRect();
            const px = (e.clientX - r.left) / r.width - 0.5;
            const py = (e.clientY - r.top) / r.height - 0.5;
            layers.forEach((l) => {
                const d = parseFloat(l.dataset.depth) || 0;
                l.style.transform = `translate3d(${px * d * 24}px, ${py * d * 24}px, 0)`;
            });
        });
        scene.addEventListener('pointerleave', () => layers.forEach((l) => { l.style.transform = ''; }));
    });
}

/* Gentle card tilt */
function initTilt() {
    document.querySelectorAll('[data-tilt]').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            const px = (e.clientX - r.left) / r.width - 0.5;
            const py = (e.clientY - r.top) / r.height - 0.5;
            card.style.transform = `perspective(900px) rotateX(${-py * 3}deg) rotateY(${px * 3}deg) translateY(-4px)`;
        });
        card.addEventListener('pointerleave', () => { card.style.transform = ''; });
    });
}

/* Accessible tabs (Section 06 panels) — arrow keys move between tabs */
function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[data-tab]')];
        const select = (tab, focus = false) => {
            tabs.forEach((t) => {
                const on = t === tab;
                t.setAttribute('aria-selected', String(on));
                t.tabIndex = on ? 0 : -1;
                const id = t.getAttribute('aria-controls');
                root.querySelector(`#${id}`)?.toggleAttribute('hidden', !on);
                root.querySelector(`[data-tab-points="${id}"]`)?.toggleAttribute('hidden', !on);
            });
            if (focus) tab.focus();
        };
        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('keydown', (e) => {
                const keys = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 };
                if (keys[e.key]) { e.preventDefault(); select(tabs[(i + keys[e.key] + tabs.length) % tabs.length], true); }
                if (e.key === 'Home') { e.preventDefault(); select(tabs[0], true); }
                if (e.key === 'End') { e.preventDefault(); select(tabs[tabs.length - 1], true); }
            });
        });
    });
}

/* Blog "Load more" — appends the next page of cards from blog.load-more */
function initLoadMore() {
    const btn = document.querySelector('[data-load-more]');
    if (!btn) return;
    const grid = document.getElementById('blogGrid');
    const status = document.querySelector('[data-load-more-status]');
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    btn.addEventListener('click', async () => {
        const next = parseInt(btn.dataset.page, 10) + 1;
        const body = new FormData();
        body.append('page', next);
        if (btn.dataset.category && btn.dataset.category !== 'all') body.append('category', btn.dataset.category);
        if (btn.dataset.search) body.append('search', btn.dataset.search);
        if (btn.dataset.excludeFeatured === '1') body.append('exclude_featured', '1');
        btn.setAttribute('data-loading', '');
        btn.disabled = true;
        try {
            const res = await fetch(btn.dataset.url, {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token },
                body,
            });
            const data = await res.json();
            const tmp = document.createElement('div');
            tmp.innerHTML = data.html;
            const cards = [...tmp.children];
            cards.forEach((c) => { c.classList.add('is-visible'); grid.appendChild(c); });
            createIcons({ icons, attrs: { 'stroke-width': 1.75, 'aria-hidden': 'true' } });
            cards[0]?.querySelector('a[href]:not([tabindex="-1"])')?.focus({ preventScroll: true });
            btn.dataset.page = String(next);
            const shown = grid.querySelectorAll('.blog-card').length;
            if (status) status.textContent = data.has_more ? `Showing ${shown} articles` : `All ${shown} articles loaded`;
            if (!data.has_more) btn.remove();
        } catch {
            if (status) status.textContent = 'Could not load more articles. Please try again.';
        } finally {
            btn.removeAttribute('data-loading');
            btn.disabled = false;
        }
    });
}

/* ── Conversion tracking ─────────────────────────────────────────────────
   Button clicks  → GA4 events: cta_click, pricing_cta_click, demo_request_click, whatsapp_click
   Completed leads → GA4 generate_lead / demo_request_submitted + Google Ads conversions,
                     sent once per lead id (transaction_id + sessionStorage guard).
   Everything is also pushed to dataLayer for GTM. IDs: window.WLO_TRACK (views/common/partials/analytics). */
const TRACK = window.WLO_TRACK || {};

function track(event, params = {}) {
    const payload = { ...params, page_path: location.pathname };
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event, ...payload });
    if (typeof window.gtag === 'function') window.gtag('event', event, payload);
}

function adsConversion(label, extra = {}) {
    if (!TRACK.ads || !label || typeof window.gtag !== 'function') return;
    window.gtag('event', 'conversion', { send_to: `${TRACK.ads}/${label}`, ...extra });
}

function initTracking() {
    document.addEventListener('click', (e) => {
        const el = e.target.closest('[data-track]');
        if (!el) return;
        const type = el.dataset.track;
        const params = {
            cta_label: el.dataset.trackLabel || el.textContent.trim().replace(/\s+/g, ' ').slice(0, 60),
            cta_location: el.dataset.trackLocation || el.closest('section[id]')?.id || 'page',
        };
        if (type === 'pricing') track('pricing_cta_click', { ...params, package: el.dataset.choosePackage });
        else if (type === 'demo') track('demo_request_click', params);
        else if (type === 'whatsapp') {
            track('whatsapp_click', params);
            adsConversion(TRACK.whatsapp); // click-based, kept separate from completed leads
        } else track('cta_click', params);
    });
}

function trackLead(form, data) {
    const id = data && data.lead_id;
    const key = `wlo_lead_${id}`;
    if (!id) return;
    try { if (sessionStorage.getItem(key)) return; sessionStorage.setItem(key, '1'); } catch { /* private mode */ }

    const pkg = form.elements.package?.value || form.elements.service?.value || '';
    const isDemo = /demo/i.test(pkg);
    const params = {
        lead_id: String(id),
        form_name: form.dataset.formName || 'contact',
        package: pkg,
        business_type: form.elements.business_type?.value || '',
        country: form.elements.country?.value || '',
    };
    track('generate_lead', params);
    adsConversion(TRACK.lead, { transaction_id: `lead-${id}` });
    if (isDemo) {
        track('demo_request_submitted', params);
        adsConversion(TRACK.demo, { transaction_id: `demo-${id}` });
    }
}

/* Mobile sticky quote bar: shows after the hero, hides while the lead form is on screen */
function initStickyCta() {
    const bar = document.querySelector('[data-sticky-cta]');
    const hero = document.querySelector('[data-hero]');
    if (!bar || !hero || !('IntersectionObserver' in window)) return;
    let pastHero = false, formVisible = false;
    const update = () => bar.toggleAttribute('data-show', pastHero && !formVisible);
    new IntersectionObserver(([e]) => { pastHero = !e.isIntersecting; update(); }).observe(hero);
    const form = document.getElementById('consultation');
    if (form) new IntersectionObserver(([e]) => { formVisible = e.isIntersecting; update(); }, { threshold: 0.15 }).observe(form);
}

/* Blog article: table of contents + scroll spy, reading progress, copy link */
function initArticle() {
    const body = document.querySelector('[data-article-body]');
    if (!body) return;

    // Reading progress (top bar + TOC percentage)
    const topBar = document.querySelector('[data-read-progress]');
    const pct = document.querySelector('[data-read-pct]');
    const bar = document.querySelector('[data-read-bar]');
    const progress = () => {
        const r = body.getBoundingClientRect();
        const total = r.height - window.innerHeight * 0.6;
        const p = Math.max(0, Math.min(1, (window.innerHeight * 0.25 - r.top) / Math.max(total, 1)));
        const v = `${Math.round(p * 100)}%`;
        if (topBar) topBar.style.width = v;
        if (bar) bar.style.width = v;
        if (pct) pct.textContent = v;
    };
    window.addEventListener('scroll', progress, { passive: true });
    window.addEventListener('resize', progress);
    progress();

    // Table of contents from h2/h3
    const headings = [...body.querySelectorAll('h2, h3')].filter((h) => h.textContent.trim());
    if (headings.length >= 2) {
        const used = new Set();
        headings.forEach((h, i) => {
            if (!h.id) {
                let id = h.textContent.trim().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 60) || `section-${i}`;
                while (used.has(id) || document.getElementById(id)) id = `${id}-${i}`;
                h.id = id;
            }
            used.add(h.id);
        });
        document.querySelectorAll('[data-toc]').forEach((nav) => {
            const list = document.createElement('ol');
            headings.forEach((h) => {
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = `#${h.id}`;
                a.textContent = h.textContent.trim();
                a.className = `toc-link${h.tagName === 'H3' ? ' is-sub' : ''}`;
                a.addEventListener('click', () => nav.closest('details')?.removeAttribute('open'));
                li.appendChild(a);
                list.appendChild(li);
            });
            nav.appendChild(list);
        });
        document.querySelectorAll('[data-toc-wrap]').forEach((w) => w.removeAttribute('hidden'));

        const links = [...document.querySelectorAll('.toc-link')];
        const setActive = (id) => links.forEach((l) => l.classList.toggle('is-active', l.getAttribute('href') === `#${id}`));
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.filter((e) => e.isIntersecting).forEach((e) => setActive(e.target.id));
            }, { rootMargin: '-110px 0px -65% 0px' });
            headings.forEach((h) => io.observe(h));
        }
    }

    // Copy link
    document.querySelectorAll('[data-copy-link]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const label = btn.querySelector('[data-copy-label]');
            try {
                await navigator.clipboard.writeText(btn.dataset.copyLink);
                if (label) label.textContent = 'Copied!';
            } catch {
                window.prompt('Copy this link:', btn.dataset.copyLink);
            }
            setTimeout(() => { if (label) label.textContent = 'Copy link'; }, 2000);
        });
    });
}
