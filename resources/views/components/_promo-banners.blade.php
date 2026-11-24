@php
    $promos = [
        ['title' => 'Cupões de desconto',  'text' => 'Poupa em cada compra',          'icon' => 'bi-ticket-perforated', 'color' => 'var(--color-orange)', 'url' => '#'],
        ['title' => 'Lojas oficiais',      'text' => 'Produtos de confiança',         'icon' => 'bi-patch-check',       'color' => 'var(--color-blue)',   'url' => '#'],
        ['title' => 'Vende connosco',      'text' => 'Chega a mais clientes',         'icon' => 'bi-shop-window',       'color' => 'var(--color-green)',  'url' => '#'],
    ];
@endphp

<section class="promos" aria-label="Promoções">
    @foreach ($promos as $promo)
        <a href="{{ $promo['url'] }}" class="promo" style="--promo: {{ $promo['color'] }}">
            <span class="promo__icon"><i class="bi {{ $promo['icon'] }}"></i></span>
            <span class="promo__text">
                <strong>{{ $promo['title'] }}</strong>
                <small>{{ $promo['text'] }}</small>
            </span>
            <i class="bi bi-arrow-right promo__arrow"></i>
        </a>
    @endforeach
</section>