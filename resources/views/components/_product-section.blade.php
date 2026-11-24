{{--
    Variáveis: $title, $icon, $color, $link, $products
    Opcional:  $countdown (true/false), $more (texto do botão "ver mais")
--}}
<section class="panel" style="--accent: {{ $color ?? 'var(--color-blue)' }}">
    <header class="section-head">
        <h2 class="section-head__title">
            <span class="section-head__icon"><i class="bi {{ $icon ?? 'bi-bag' }}"></i></span>
            {{ $title }}
            @if ($countdown ?? false)
                <span class="countdown" title="Termina hoje">
                    <i class="bi bi-clock"></i>
                    <span data-countdown>00:00:00</span>
                </span>
            @endif
        </h2>

        <a href="{{ $link ?? '#' }}" class="section-head__link">
            Ver todos <i class="bi bi-arrow-right"></i>
        </a>
    </header>

    <div class="product-grid">
        @foreach ($products as $product)
            @include('components._product-card', ['product' => $product])
        @endforeach
    </div>

    @if (!empty($more))
        <div class="panel__more">
            <a href="{{ $link ?? '#' }}" class="btn btn--outline">{{ $more }}</a>
        </div>
    @endif
</section>