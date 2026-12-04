@props([
    'title',
    'value',
    'icon' => 'bi-bar-chart',
    'tone' => 'blue',
    'hint' => null,
    'trend' => null,
])
<article class="stat-card stat-card--{{ $tone }}">
    <div class="stat-card__top">
        <span class="stat-card__icon"><i class="bi {{ $icon }}"></i></span>
        @if ($trend)
            <span class="stat-card__trend"><i class="bi bi-arrow-up-right"></i> {{ $trend }}</span>
        @endif
    </div>
    <p class="stat-card__value">{{ $value }}</p>
    <p class="stat-card__title">{{ $title }}</p>
    @if ($hint)
        <p class="stat-card__hint">{{ $hint }}</p>
    @endif
</article>
