<div class="buybox">
    <div class="buybox__top">
        @if (!empty($product['tag']))
            <span class="tag tag--official">{{ $product['tag'] }}</span>
        @endif
        <span class="buybox__sku">Ref. {{ $product['sku'] }}</span>
    </div>

    <h1 class="buybox__title">{{ $product['title'] }}</h1>

    <div class="buybox__meta">
        <a href="#avaliacoes" class="rating-link">
            <strong>{{ number_format($average, 1, ',', '') }}</strong>
            {{ $stars($average) }}
            <span>({{ $total }} avaliações)</span>
        </a>
        <span class="buybox__sold">{{ $product['sold'] }}</span>
    </div>

    <div class="buybox__price">
        <strong>{{ $fmt($product['price']) }}</strong>
        @if ($discount)
            <s>{{ $fmt($product['old']) }}</s>
            <span class="buybox__off">-{{ $discount }}%</span>
        @endif
    </div>

    @foreach ($product['options'] as $label => $values)
        <div class="option" data-option>
            <p class="option__label">{{ $label }}: <strong data-option-value>{{ $values[0] }}</strong></p>
            <div class="option__chips" role="radiogroup" aria-label="{{ $label }}">
                @foreach ($values as $k => $value)
                    <button type="button" role="radio"
                            class="chip {{ $k === 0 ? 'is-active' : '' }}"
                            aria-checked="{{ $k === 0 ? 'true' : 'false' }}"
                            data-value="{{ $value }}">{{ $value }}</button>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="buybox__qty">
        <div class="qty">
            <button type="button" data-qty="-1" aria-label="Diminuir quantidade"><i class="bi bi-dash"></i></button>
            <input id="qty" type="number" value="1" min="1" max="{{ $product['stock'] }}" aria-label="Quantidade">
            <button type="button" data-qty="1" aria-label="Aumentar quantidade"><i class="bi bi-plus"></i></button>
        </div>
        <span class="buybox__stock"><i class="bi bi-check-circle-fill"></i> {{ $product['stock'] }} em stock</span>
    </div>

    <div class="buybox__actions">
        <button type="button" class="btn btn--solid" data-add-cart>
            Comprar agora <i class="bi bi-arrow-right"></i>
        </button>
        <button type="button" class="btn btn--outline" data-add-cart>
            <i class="bi bi-cart3"></i> Adicionar ao carrinho
        </button>
        <button type="button" class="icon-btn" data-wish aria-pressed="false" aria-label="Adicionar à lista de desejos">
            <i class="bi bi-heart"></i>
        </button>
    </div>

    <ul class="perks">
        @foreach ($product['perks'] as $perk)
            <li><i class="bi {{ $perk['icon'] }}"></i><span>{{ $perk['text'] }}</span></li>
        @endforeach
    </ul>

    <div class="seller-card">
        <span class="seller-card__avatar"><i class="bi bi-shop"></i></span>
        <div>
            <strong>
                {{ $product['seller']['name'] }}
                @if ($product['seller']['official'])
                    <i class="bi bi-patch-check-fill" title="Loja oficial"></i>
                @endif
            </strong>
            <small><i class="bi bi-geo-alt"></i> {{ $product['seller']['city'] }}</small>
        </div>
        <a href="#" class="seller-card__link">Ver loja <i class="bi bi-arrow-right"></i></a>
    </div>
</div>