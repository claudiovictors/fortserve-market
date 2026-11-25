@php
    $discount = (!empty($product['old']) && $product['old'] > $product['price'])
        ? round((1 - $product['price'] / $product['old']) * 100)
        : null;
    $fmt = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';
@endphp

<article class="product">
    <div class="product__media">
        @if (!empty($product['image']))
            <img src="{{ asset($product['image']) }}" alt="{{ $product['title'] }}" loading="lazy">
        @else
            <span class="product__ph"></span>
        @endif

        @if ($discount)
            <span class="product__discount">-{{ $discount }}%</span>
        @endif

        <button type="button" class="product__wish" aria-pressed="false"
                aria-label="Adicionar à lista de desejos">
            <i class="bi bi-heart"></i>
        </button>
    </div>

    <div class="product__body">
        <h3 class="product__title">
            @if (!empty($product['tag']))
                <span class="tag {{ $product['tag'] === 'Oficial' ? 'tag--official' : 'tag--pick' }}">{{ $product['tag'] }}</span>
            @endif
            <a href="{{ $product['url'] ?? '#' }}" class="product__link">{{ $product['title'] }}</a>
        </h3>

        <p class="product__price">
            <strong>{{ $fmt($product['price']) }}</strong>
            @if (!empty($product['old']))
                <s>{{ $fmt($product['old']) }}</s>
            @endif
        </p>

        @if (!empty($product['rating']))
            <p class="product__rating"><i class="bi bi-star-fill"></i> {{ number_format($product['rating'], 1, ',', '') }}</p>
        @endif

        @if (!empty($product['sold']))
            <p class="product__sold">{{ $product['sold'] }}</p>
        @endif

        @if (!empty($product['city']))
            <p class="product__city"><i class="bi bi-geo-alt"></i>{{ $product['city'] }}</p>
        @endif
    </div>
</article>