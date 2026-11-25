@php
    // Carrossel principal (esquerda)
    $slides = [
        ['image' => 'assets/products/banner.jpg',    'mobile' => null, 'alt' => 'Destaque 1', 'url' => '#'],
        ['image' => 'assets/products/banner1.jpg',   'mobile' => null, 'alt' => 'Destaque 2', 'url' => '#'],
        ['image' => 'assets/products/banner2.jpg',   'mobile' => null, 'alt' => 'Destaque 3', 'url' => '#'],
        ['image' => 'assets/products/banner3.webp',  'mobile' => null, 'alt' => 'Destaque 4', 'url' => '#'],
    ];

    // Dois banners fixos (direita). Sem "image", mostra o texto sobre a cor de fundo.
    $banners = [
        ['image' => null, 'alt' => 'Cupons', 'url' => '#', 'bg' => 'var(--color-orange)',
         'text' => 'Aproveite ofertas com cupões de desconto'],
        ['image' => null, 'alt' => 'Lojas oficiais', 'url' => '#', 'bg' => 'var(--color-primary)',
         'text' => 'Lojas oficiais com produtos de confiança'],
    ];

    // Atalhos por baixo do hero
    $shortcuts = [
        ['label' => 'Ofertas',        'icon' => 'bi-tag-fill',          'color' => 'var(--color-orange)', 'url' => url('/produtos?promo=1&ordem=desconto')],
        ['label' => 'Cupões',         'icon' => 'bi-ticket-perforated', 'color' => 'var(--color-orange)', 'url' => '#'],
        ['label' => 'Novidades',      'icon' => 'bi-stars',             'color' => 'var(--color-yellow)', 'url' => url('/produtos')],
        ['label' => 'Mais vendidos',  'icon' => 'bi-fire',              'color' => 'var(--color-orange)', 'url' => url('/produtos?ordem=vendidos')],
        ['label' => 'Loja Alimentar', 'icon' => 'bi-basket2-fill',      'color' => 'var(--color-green)',  'url' => url('/produtos?categoria=alimentar')],
        ['label' => 'Construção',     'icon' => 'bi-bricks',            'color' => 'var(--color-yellow)', 'url' => url('/produtos?categoria=construcao')],
        ['label' => 'Informática',    'icon' => 'bi-laptop',            'color' => 'var(--color-blue)',   'url' => url('/produtos?categoria=informatica')],
        ['label' => 'Marketplace',    'icon' => 'bi-shop-window',       'color' => 'var(--color-orange)', 'url' => url('/produtos')],
        ['label' => 'Vender',         'icon' => 'bi-cash-coin',         'color' => 'var(--color-green)',  'url' => '#'],
    ];
@endphp

<section class="hero container">
    <div class="hero__grid">

        {{-- Carrossel principal --}}
        <div class="hero__carousel" aria-roledescription="carrossel" aria-label="Destaques">
            <div class="hero__stage">
                @foreach ($slides as $i => $slide)
                    <a href="{{ $slide['url'] }}"
                       class="hero__slide {{ $i === 0 ? 'is-active' : '' }}"
                       aria-roledescription="slide"
                       aria-label="{{ $i + 1 }} de {{ count($slides) }}"
                       @if ($i !== 0) aria-hidden="true" tabindex="-1" @endif>
                        <picture>
                            @if ($slide['mobile'])
                                <source media="(max-width: 640px)" srcset="{{ asset($slide['mobile']) }}">
                            @endif
                            <img src="{{ asset($slide['image']) }}"
                                 alt="{{ $slide['alt'] }}"
                                 @if ($i !== 0) loading="lazy" @endif>
                        </picture>
                    </a>
                @endforeach
            </div>

            <div class="hero__dots" role="tablist" aria-label="Escolher slide">
                @foreach ($slides as $i => $slide)
                    <button type="button" role="tab"
                            class="hero__dot {{ $i === 0 ? 'is-active' : '' }}"
                            data-hero-dot="{{ $i }}"
                            aria-label="Ir para o slide {{ $i + 1 }}"
                            aria-selected="{{ $i === 0 ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
        </div>

        {{-- Banners laterais --}}
        <div class="hero__side">
            @foreach ($banners as $banner)
                <a href="{{ $banner['url'] }}" class="hero__banner" style="--banner-bg: {{ $banner['bg'] }}">
                    @if ($banner['image'])
                        <img src="{{ asset($banner['image']) }}" alt="{{ $banner['alt'] }}">
                    @else
                        <span>{{ $banner['text'] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    {{-- Atalhos --}}
    <nav class="hero__shortcuts" aria-label="Atalhos">
        @foreach ($shortcuts as $item)
            <a href="{{ $item['url'] }}" class="shortcut" style="--shortcut-color: {{ $item['color'] }}">
                <span class="shortcut__icon"><i class="bi {{ $item['icon'] }}"></i></span>
                <span class="shortcut__label">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
</section>

<script>
    (function () {
        const root   = document.querySelector('.hero__carousel');
        const slides = [...root.querySelectorAll('.hero__slide')];
        const dots   = [...root.querySelectorAll('[data-hero-dot]')];
        const DELAY  = 6000;
        let index = 0, timer = null;

        function show(n) {
            index = (n + slides.length) % slides.length;
            slides.forEach((s, i) => {
                const on = i === index;
                s.classList.toggle('is-active', on);
                s.setAttribute('aria-hidden', on ? 'false' : 'true');
                on ? s.removeAttribute('tabindex') : s.setAttribute('tabindex', '-1');
            });
            dots.forEach((d, i) => {
                d.classList.toggle('is-active', i === index);
                d.setAttribute('aria-selected', i === index ? 'true' : 'false');
            });
        }

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const start  = () => { if (!reduce && !timer) timer = setInterval(() => show(index + 1), DELAY); };
        const stop   = () => { clearInterval(timer); timer = null; };
        const reset  = () => { stop(); start(); };

        dots.forEach(d => d.addEventListener('click', () => { show(+d.dataset.heroDot); reset(); }));

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);
        root.addEventListener('focusout', start);

        // Deslizar com o dedo
        let x0 = null;
        root.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; }, { passive: true });
        root.addEventListener('touchend', e => {
            if (x0 === null) return;
            const dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 50) { show(index + (dx < 0 ? 1 : -1)); reset(); }
            x0 = null;
        });

        start();
    })();
</script>