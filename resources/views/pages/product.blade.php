@extends('layouts.main')

@php
    $fmt = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';

    $stars = function ($rating, $class = '') {
        $html = '<span class="stars ' . $class . '" role="img" aria-label="' . number_format($rating, 1, ',', '') . ' de 5 estrelas">';
        for ($i = 1; $i <= 5; $i++) {
            if ($rating >= $i)            $html .= '<i class="bi bi-star-fill"></i>';
            elseif ($rating >= $i - 0.5)  $html .= '<i class="bi bi-star-half"></i>';
            else                          $html .= '<i class="bi bi-star"></i>';
        }
        return new \Illuminate\Support\HtmlString($html . '</span>');
    };

    $discount = (!empty($product['old']) && $product['old'] > $product['price'])
        ? round((1 - $product['price'] / $product['old']) * 100) : null;
@endphp

@section('title', $product['title'])

@section('content')
    <main class="home container product-page">

        <nav class="breadcrumb" aria-label="Caminho">
            <a href="{{ route('home.index') }}">Início</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('products.index') }}">Produtos</a>
            @if ($productModel->category)
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('products.index', ['categoria' => $productModel->category->slug]) }}">{{ $productModel->category->name }}</a>
            @endif
            <i class="bi bi-chevron-right"></i>
            <span aria-current="page">{{ $product['title'] }}</span>
        </nav>

        <section class="panel product-top">
            @include('components.products._product-gallery')
            @include('components.products._product-buybox')
        </section>

        <nav class="page-nav" aria-label="Secções do produto">
            <a href="#descricao">Descrição</a>
            <a href="#especificacoes">Especificações</a>
            <a href="#avaliacoes">Avaliações ({{ $total }})</a>
        </nav>

        @include('components.products._product-details')
        @include('components.products._product-reviews')

        @if (! empty($related))
            @include('components.products._product-section', [
                'title' => 'Também pode gostar', 'icon' => 'bi-stars',
                'color' => 'var(--color-blue)', 'link' => route('products.index'),
                'products' => $related,
            ])
        @endif

        @include('components.products._benefits')
    </main>

    {{-- Barra de compra fixa (telemóvel) --}}
    <div class="buybar">
        <div class="buybar__price">
            <strong>{{ $fmt($product['price']) }}</strong>
            @if ($discount)<s>{{ $fmt($product['old']) }}</s>@endif
        </div>
        <button type="button" class="btn btn--solid" data-buy-now @disabled($product['stock'] <= 0)>Comprar</button>
    </div>

    <div class="toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>
    (function () {
        const $  = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => [...r.querySelectorAll(s)];

        /* ---------- Galeria ---------- */
        const mainImg = $('#galleryImage'), mainWrap = $('[data-gallery-main]');
        $$('[data-gallery-thumb]').forEach(btn => btn.addEventListener('click', () => {
            mainImg.src = btn.dataset.galleryThumb;
            $$('[data-gallery-thumb]').forEach(b => b.classList.toggle('is-active', b === btn));
        }));
        mainWrap.addEventListener('mousemove', e => {
            const r = mainWrap.getBoundingClientRect();
            mainImg.style.transformOrigin =
                `${(e.clientX - r.left) / r.width * 100}% ${(e.clientY - r.top) / r.height * 100}%`;
        });

        /* ---------- Opções ---------- */
        $$('[data-option]').forEach(group => group.addEventListener('click', e => {
            const chip = e.target.closest('.chip');
            if (!chip) return;
            $$('.chip', group).forEach(c => {
                c.classList.toggle('is-active', c === chip);
                c.setAttribute('aria-checked', c === chip);
            });
            $('[data-option-value]', group).textContent = chip.dataset.value;
        }));

        /* ---------- Quantidade ---------- */
        const qty = $('#qty'), max = +qty.max || 99;
        const clamp = v => Math.min(max, Math.max(1, +v || 1));
        $$('[data-qty]').forEach(b => b.addEventListener('click', () => { qty.value = clamp(+qty.value + +b.dataset.qty); }));
        qty.addEventListener('change', () => { qty.value = clamp(qty.value); });

        /* ---------- Comprar agora (barra fixa) ---------- */
        $$('[data-buy-now]').forEach(btn => btn.addEventListener('click', () => {
            const form = $('[data-buy-form]');
            if (!form) return;

            let redirect = form.querySelector('input[name="redirect"]');
            if (!redirect) {
                redirect = document.createElement('input');
                redirect.type = 'hidden';
                redirect.name = 'redirect';
                form.appendChild(redirect);
            }
            redirect.value = 'checkout';
            form.requestSubmit();
        }));

        /* ---------- Avaliações: filtro + ordenação ---------- */
        const list = $('[data-review-list]');
        const countEl = $('[data-review-count]');
        const emptyEl = $('[data-review-empty]');
        const clearBtn = $('.dist__clear');
        const sortEl = $('[data-review-sort]');
        let filter = 'all';

        function render() {
            if (!list || !countEl) return;

            const sort = sortEl.value;
            const items = $$('.review', list).sort((a, b) => {
                if (sort === 'helpful') return b.dataset.helpful - a.dataset.helpful;
                if (sort === 'high')    return b.dataset.rating - a.dataset.rating;
                if (sort === 'low')     return a.dataset.rating - b.dataset.rating;
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            });
            let shown = 0;
            items.forEach(li => {
                list.appendChild(li);
                const ok = filter === 'all' || li.dataset.rating === filter;
                li.hidden = !ok;
                if (ok) shown++;
            });
            countEl.textContent = shown + (shown === 1 ? ' avaliação' : ' avaliações');
            if (emptyEl) emptyEl.hidden = shown > 0;
            if (clearBtn) clearBtn.hidden = filter === 'all';
            $$('.dist__row').forEach(r => {
                const on = r.dataset.filter === filter;
                r.classList.toggle('is-active', on);
                r.setAttribute('aria-pressed', on);
            });
        }

        $$('[data-filter]').forEach(b => b.addEventListener('click', () => {
            filter = (b.dataset.filter === filter || b.dataset.filter === 'all') ? 'all' : b.dataset.filter;
            render();
        }));
        if (sortEl) sortEl.addEventListener('change', render);

        // Útil
        if (list) {
            list.addEventListener('click', e => {
                const btn = e.target.closest('.helpful');
                if (!btn) return;
                const on = btn.getAttribute('aria-pressed') !== 'true';
                const li = btn.closest('.review'), num = $('span', btn);
                const n = (+num.textContent) + (on ? 1 : -1);
                num.textContent = n;
                li.dataset.helpful = n;
                btn.setAttribute('aria-pressed', on);
                btn.classList.toggle('is-active', on);
            });
        }

        render();
    })();
    </script>
@endpush
