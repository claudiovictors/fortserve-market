<section class="panel" style="--accent: {{ $color ?? 'var(--color-blue)' }}">
    <header class="section-head">
        <h2 class="section-head__title">
            {{ $title }}
        </h2>

        <a href="{{ $link ?? '#' }}" class="section-head__link">
            Ver todos <i class="bi bi-arrow-right"></i>
        </a>
    </header>

    <div class="product-grid">
        @foreach ($products as $product)
            @include('components.products._product-card', ['product' => $product])
        @endforeach
    </div>

    @if (!empty($more))
        <div class="panel__more">
            <a href="{{ $link ?? '#' }}" class="btn btn--outline">{{ $more }}</a>
        </div>
    @endif
</section>