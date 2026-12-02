{{-- Conversion tracking. Loads Google tags only when IDs are configured (Admin → Website Settings → System, or .env).
     Events are pushed to dataLayer either way, so GTM can pick them up. See resources/js/app.js → track(). --}}
@php $wloTrack = wlo_tracking(); @endphp
<script>
    window.dataLayer = window.dataLayer || [];
    window.WLO_TRACK = @json($wloTrack);
</script>
@if(!empty($wloTrack['gtm']))
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $wloTrack['gtm'] }}');</script>
@endif
@if(!empty($wloTrack['ga4']) || !empty($wloTrack['ads']))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $wloTrack['ga4'] ?? $wloTrack['ads'] }}"></script>
<script>
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    @if(!empty($wloTrack['ga4']))gtag('config', '{{ $wloTrack['ga4'] }}');@endif
    @if(!empty($wloTrack['ads']))gtag('config', '{{ $wloTrack['ads'] }}');@endif
</script>
@endif
