@php
    $benefits = [
        ['icon' => 'bi-shield-check',   'title' => 'Compra segura',     'text' => 'Pagamentos protegidos'],
        ['icon' => 'bi-receipt',        'title' => 'Fatura legal',      'text' => 'Em compras com fatura'],
        ['icon' => 'bi-award',          'title' => 'Garantia',          'text' => 'Nos produtos elegíveis'],
        ['icon' => 'bi-headset',        'title' => 'Suporte',           'text' => 'Segunda a sexta, 8h–17h'],
    ];
@endphp

<section class="benefits" aria-label="Vantagens">
    @foreach ($benefits as $b)
        <div class="benefit">
            <span class="benefit__icon"><i class="bi {{ $b['icon'] }}"></i></span>
            <div>
                <strong>{{ $b['title'] }}</strong>
                <small>{{ $b['text'] }}</small>
            </div>
        </div>
    @endforeach
</section>