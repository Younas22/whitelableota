{{-- White / blue logo picker — Administrators click any logo marked with data-logo-spot (App\Services\BrandLogo::attrs). Styles: admin.css (.lgs-*). --}}
@if(\App\Services\BrandLogo::canEdit())
<script>
(function () {
    var logos = document.querySelectorAll('[data-logo-spot]');
    if (!logos.length) return;
    var URL_SAVE = @json(route('admin.settings.logo-spot'));
    var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || @json(csrf_token());
    var SRC = { blue: @json(\App\Services\BrandLogo::url('blue')), white: @json(\App\Services\BrandLogo::url('white')) };

    var pop = document.createElement('div');
    pop.className = 'lgs-pop no-print';
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-label', 'Choose logo colour');
    pop.hidden = true;
    var title = document.createElement('div'); title.className = 'lgs-title'; title.textContent = 'Logo colour';
    var opts = document.createElement('div'); opts.className = 'lgs-opts';
    var msg = document.createElement('div'); msg.className = 'lgs-msg'; msg.setAttribute('role', 'status');
    ['blue', 'white'].forEach(function (v) {
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'lgs-opt lgs-opt--' + v; b.dataset.variant = v;
        var sw = document.createElement('span'); sw.className = 'lgs-swatch';
        var im = document.createElement('img'); im.src = SRC[v]; im.alt = '';
        var tx = document.createElement('span'); tx.textContent = v === 'white' ? 'White logo' : 'Blue logo';
        sw.appendChild(im); b.append(sw, tx); opts.appendChild(b);
    });
    pop.append(title, opts, msg);
    document.body.appendChild(pop);

    var current = null;
    function place(el) {
        var r = el.getBoundingClientRect(), vw = document.documentElement.clientWidth;
        var left = Math.min(r.left, vw - pop.offsetWidth - 12);
        pop.style.top = (r.bottom + window.scrollY + 8) + 'px';
        pop.style.left = (Math.max(12, left) + window.scrollX) + 'px';
    }
    function open(el) {
        current = el; msg.textContent = '';
        pop.querySelectorAll('.lgs-opt').forEach(function (b) {
            var on = b.dataset.variant === el.dataset.logoVariant;
            b.classList.toggle('is-current', on); b.setAttribute('aria-pressed', on ? 'true' : 'false'); b.disabled = false;
        });
        pop.hidden = false; place(el);
        pop.querySelector('.lgs-opt.is-current').focus();
    }
    function close(refocus) {
        if (pop.hidden) return;
        pop.hidden = true;
        if (refocus && current) current.focus();
        current = null;
    }
    logos.forEach(function (el) {
        el.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); current === el && !pop.hidden ? close(false) : open(el); });
        el.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(el); } });
    });
    pop.addEventListener('click', function (e) {
        e.stopPropagation();
        var b = e.target.closest('.lgs-opt'); if (!b || !current) return;
        var v = b.dataset.variant, spot = current.dataset.logoSpot;
        if (v === current.dataset.logoVariant) { close(true); return; }
        pop.querySelectorAll('.lgs-opt').forEach(function (x) { x.disabled = true; });
        msg.textContent = 'Saving…'; msg.classList.remove('is-error');
        fetch(URL_SAVE, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify({ spot: spot, variant: v }) })
            .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
            .then(function (d) {
                document.querySelectorAll('[data-logo-spot="' + d.spot + '"]').forEach(function (img) { img.src = d.url; img.dataset.logoVariant = d.variant; });
                close(true);
            })
            .catch(function () {
                msg.textContent = 'Could not save. Please try again.'; msg.classList.add('is-error');
                pop.querySelectorAll('.lgs-opt').forEach(function (x) { x.disabled = false; });
            });
    });
    document.addEventListener('click', function () { close(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(true); });
    window.addEventListener('resize', function () { if (!pop.hidden && current) place(current); });
})();
</script>
@endif
