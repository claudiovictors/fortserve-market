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

        @auth
            <button type="button" class="product__wish" aria-pressed="false"
                    data-wish-url="{{ route('favorites.toggle', $product['slug']) }}"
                    aria-label="Adicionar à lista de desejos">
                <i class="bi bi-heart"></i>
            </button>
        @else
            <a href="{{ route('login') }}" class="product__wish" aria-label="Entrar para guardar nos favoritos">
                <i class="bi bi-heart"></i>
            </a>
        @endauth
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

        @if (!empty($product['store']))
            <p class="product__store">
                <i class="bi bi-shop"></i>
                @if (!empty($product['store_url']))
                    <a href="{{ $product['store_url'] }}">{{ $product['store'] }}</a>
                @else
                    <span>{{ $product['store'] }}</span>
                @endif
            </p>
        @endif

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