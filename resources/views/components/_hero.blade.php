@php
    $slides = [
        ['image' => 'assets/products/banned.jpg', 'mobile' => null, 'alt' => 'Destaque 1', 'url' => '#'],
        ['image' => 'assets/products/banned.jpg', 'mobile' => null, 'alt' => 'Destaque 2', 'url' => '#'],
        ['image' => 'assets/products/bannes.jpg', 'mobile' => null, 'alt' => 'Destaque 3', 'url' => '#'],
        ['image' => 'assets/products/bannerss.webp', 'mobile' => null, 'alt' => 'Destaque 4', 'url' => '#'],
    ];
@endphp

<section class="hero" aria-roledescription="carrossel" aria-label="Destaques">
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
</section>

<script>
    (function () {
        const root   = document.querySelector('.hero');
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