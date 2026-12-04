@props(['title' => null, 'subtitle' => null])
<div class="page-head">
    <div>
        @if ($title)
            <h1 class="page-head__title">{{ $title }}</h1>
        @endif
        @if ($subtitle)
            <p class="page-head__subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="page-head__actions">{{ $actions }}</div>
    @endisset
</div>
