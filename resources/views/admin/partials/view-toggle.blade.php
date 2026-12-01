{{-- Grid / List switch. Usage: @include('admin.partials.view-toggle', ['view' => $view]) — keeps the current filters. --}}
<div class="cm-view-toggle" role="group" aria-label="Layout">
    <a href="{{ request()->fullUrlWithQuery(['view' => 'grid', 'page' => null]) }}" class="{{ $view === 'grid' ? 'is-active' : '' }}" title="Grid view" aria-label="Grid view" @if($view === 'grid') aria-current="true" @endif><i class="bi bi-grid-3x3-gap"></i></a>
    <a href="{{ request()->fullUrlWithQuery(['view' => 'list', 'page' => null]) }}" class="{{ $view === 'list' ? 'is-active' : '' }}" title="List view" aria-label="List view" @if($view === 'list') aria-current="true" @endif><i class="bi bi-list-ul"></i></a>
</div>
