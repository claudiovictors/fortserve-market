@props(['title' => null, 'subtitle' => null])
<section {{ $attributes->class(['dash-card' => true]) }}>
    @if ($title || isset($actions))
        <header class="dash-card__head">
            <div>
                @if ($title)<h2 class="dash-card__title">{{ $title }}</h2>@endif
                @if ($subtitle)<p class="dash-card__subtitle">{{ $subtitle }}</p>@endif
            </div>
            @isset($actions)<div class="dash-card__actions">{{ $actions }}</div>@endisset
        </header>
    @endif

    <div class="dash-card__body">
        {{ $slot }}
    </div>
</section>
