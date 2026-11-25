@extends('layouts.main')

@php
    /*
     * DADOS DE EXEMPLO — troca pelos produtos da base de dados (controller).
     * Campos: title, price (Kz), old (preço antigo, opcional), sold, city,
     *         tag ('Oficial' | 'Indicado' | null), image (caminho em public/), url.
     */
    $images = [
        'assets/products/img-1.webp',
        'assets/products/img-2.webp',
        'assets/products/img-3.webp',
        'assets/products/img-4.jpeg',
    ];
    $n = 0; // vai alternando entre as imagens acima (enquanto não tens fotos reais)

    $p = function ($title, $price, $old = null, $sold = null, $city = 'Luanda', $tag = null) use ($images, &$n) {
        return [
            'title' => $title, 'price' => $price, 'old' => $old, 'sold' => $sold,
            'city'  => $city,  'tag'   => $tag,
            'image' => $images[$n++ % count($images)],
            'url'   => route('products.index'),
        ];
    };

    $deals = [
        $p('Smartphone 128GB Dual SIM',            185000, 249000, '1 mil+ vendidos', 'Luanda',   'Oficial'),
        $p('Portátil Core i5 8GB/512GB SSD',       520000, 640000, '320 vendidos',    'Luanda',   'Oficial'),
        $p('Arroz Agulha 25kg',                     38500,  45000, '3 mil+ vendidos', 'Benguela', null),
        $p('Cimento Cola 25kg',                      9800,  12500, '870 vendidos',    'Huambo',   'Indicado'),
        $p('Auscultadores Bluetooth com ANC',       42000,  68000, '450 vendidos',    'Luanda',   null),
        $p('Televisor LED 43" Smart Full HD',      230000, 310000, '95 vendidos',     'Luanda',   'Oficial'),
    ];

    $best = [
        $p('Óleo Alimentar 5L',                     12500,  14000, '5 mil+ vendidos', 'Luanda',   null),
        $p('Kit de Ferramentas 108 peças',          28900,  39000, '1 mil+ vendidos', 'Luanda',   'Indicado'),
        $p('Router Wi-Fi 6 Dual Band',              31000,  42000, '640 vendidos',    'Luanda',   'Oficial'),
        $p('Açúcar 10kg',                           14800,  null,  '2 mil+ vendidos', 'Benguela', null),
        $p('Powerbank 20000mAh',                    13500,  19900, '980 vendidos',    'Luanda',   null),
        $p('Tinta Plástica Branca 20L',             36500,  44000, '410 vendidos',    'Huíla',    null),
    ];

    $food = [
        $p('Leite UHT Meio-Gordo (pack 12)',        15900,  17500, '1 mil+ vendidos', 'Luanda',   null),
        $p('Massa Esparguete 500g (20 un.)',        11200,  13000, '720 vendidos',    'Luanda',   null),
        $p('Feijão Maquia 5kg',                     16400,  null,  '1 mil+ vendidos', 'Huambo',   null),
        $p('Farinha de Trigo 25kg',                 21000,  24500, '530 vendidos',    'Benguela', 'Indicado'),
        $p('Sumo Natural 1L (pack 12)',             13800,  16000, '340 vendidos',    'Luanda',   null),
        $p('Frango Congelado 10kg',                 29500,  33000, '860 vendidos',    'Luanda',   null),
    ];

    $build = [
        $p('Varão de Ferro 12mm (12m)',              7900,   9200, '1 mil+ vendidos', 'Luanda',   null),
        $p('Berbequim sem fio 20V + 2 baterias',    54000,  72000, '210 vendidos',    'Luanda',   'Oficial'),
        $p('Chapa Zincada 3m (10 un.)',             48000,  null,  '300 vendidos',    'Huambo',   null),
        $p('Cimento Portland 42,5 (saco 50kg)',      6400,   7200, '4 mil+ vendidos', 'Luanda',   'Indicado'),
        $p('Cabo Eléctrico 2,5mm (100m)',           39000,  46000, '150 vendidos',    'Benguela', null),
        $p('Capacete de Segurança + Luvas',          4800,   6500, '690 vendidos',    'Luanda',   null),
    ];

    $tech = [
        $p('Monitor 24" Full HD IPS',               98000, 125000, '170 vendidos',    'Luanda',   'Oficial'),
        $p('Impressora Multifunções Wi-Fi',         89000, 110000, '85 vendidos',     'Luanda',   'Oficial'),
        $p('Teclado e Rato Sem Fios',                9500,  14000, '1 mil+ vendidos', 'Luanda',   null),
        $p('Disco SSD 1TB',                         62000,  78000, '240 vendidos',    'Luanda',   'Indicado'),
        $p('Tablet 10" 64GB',                      105000, 139000, '120 vendidos',    'Luanda',   null),
        $p('Câmara de Segurança Wi-Fi 2K',          21500,  29000, '310 vendidos',    'Luanda',   null),
    ];

    $forYou = [
        $p('Ar Condicionado 12000 BTU',            340000, 410000, '60 vendidos',     'Luanda',   'Oficial'),
        $p('Frigorífico Combinado 300L',           380000, null,   '40 vendidos',     'Luanda',   'Oficial'),
        $p('Gerador a Gasolina 3kVA',              280000, 335000, '35 vendidos',     'Benguela', null),
        $p('Painel Solar 550W',                    115000, 140000, '70 vendidos',     'Luanda',   'Indicado'),
        $p('Fogão 4 Bocas com Forno',              145000, 175000, '55 vendidos',     'Huambo',   null),
        $p('Ventoinha de Pé 18"',                   18500,  24000, '410 vendidos',    'Luanda',   null),
        $p('Máquina de Lavar 8kg',                 295000, 349000, '30 vendidos',     'Luanda',   'Oficial'),
        $p('Bateria de Lítio 12V 100Ah',           160000, null,   '25 vendidos',     'Luanda',   null),
        $p('Inversor 2000W Onda Pura',              95000, 118000, '48 vendidos',     'Luanda',   null),
        $p('Cadeira de Escritório Ergonómica',      72000,  90000, '110 vendidos',    'Luanda',   null),
        $p('Secretária 120cm',                      58000,  null,  '90 vendidos',     'Luanda',   null),
        $p('Candeeiro LED Recarregável',             6900,   9500, '1 mil+ vendidos', 'Luanda',   null),
    ];
@endphp

@section('title', 'Início')

@section('content')
    @include('components._hero')

    <main class="home container">

        @include('components.products._product-section', [
            'title' => 'Ofertas do dia', 'icon' => 'bi-lightning-charge-fill',
            'color' => 'var(--color-orange)', 'link' => route('products.index'), 'countdown' => true,
            'products' => $deals,
        ])

        @include('components._promo-banners')

        @include('components.products._product-section', [
            'title' => 'Mais vendidos', 'icon' => 'bi-fire',
            'color' => 'var(--color-orange)', 'link' => route('products.index'),
            'products' => $best,
        ])

        @include('components.products._product-section', [
            'title' => 'Loja Alimentar', 'icon' => 'bi-basket2-fill',
            'color' => 'var(--color-green)', 'link' => route('products.index'),
            'products' => $food,
        ])

        @include('components.products._product-section', [
            'title' => 'Construção', 'icon' => 'bi-bricks',
            'color' => 'var(--color-yellow)', 'link' => route('products.index'),
            'products' => $build,
        ])

        @include('components.products._seller-cta')

        @include('components.products._product-section', [
            'title' => 'Informática', 'icon' => 'bi-laptop',
            'color' => 'var(--color-blue)', 'link' => route('products.index'),
            'products' => $tech,
        ])

        @include('components.products._product-section', [
            'title' => 'Para si', 'icon' => 'bi-stars',
            'color' => 'var(--color-blue)', 'link' => route('products.index'),
            'products' => $forYou, 'more' => 'Ver mais produtos',
        ])

        @include('components.products._benefits')
    </main>
@endsection

@push('scripts')
    <script>
        // Contagem decrescente até ao fim do dia
        (function () {
            const els = document.querySelectorAll('[data-countdown]');
            if (!els.length) return;
            const pad = n => String(n).padStart(2, '0');
            function tick() {
                const now = new Date(), end = new Date(now);
                end.setHours(23, 59, 59, 999);
                const s = Math.max(0, Math.floor((end - now) / 1000));
                const t = `${pad(Math.floor(s / 3600))}:${pad(Math.floor(s % 3600 / 60))}:${pad(s % 60)}`;
                els.forEach(e => e.textContent = t);
            }
            tick();
            setInterval(tick, 1000);
        })();

        // Lista de desejos (visual; liga ao backend quando tiveres a rota)
        document.addEventListener('click', e => {
            const btn = e.target.closest('.product__wish');
            if (!btn) return;
            const on = btn.classList.toggle('is-active');
            btn.setAttribute('aria-pressed', on);
            const i = btn.querySelector('i');
            i.classList.toggle('bi-heart', !on);
            i.classList.toggle('bi-heart-fill', on);
        });
    </script>
@endpush