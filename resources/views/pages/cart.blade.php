@extends('layouts.main')

@php
    $fmt = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';

    /*
     * DADOS DE EXEMPLO — troca pelos itens do carrinho (sessão/base de dados).
     * Campos: id, title, image, options, seller, price (Kz), old (opcional), qty, stock, url.
     */
    $items = [
        ['id' => 1, 'title' => 'Smartphone 128GB Dual SIM 6,7" AMOLED 120Hz', 'image' => 'assets/products/img-1.webp',
         'options' => 'Cor: Preto · Armazenamento: 128GB', 'seller' => 'TecnoLuanda Store',
         'price' => 185000, 'old' => 249000, 'qty' => 1, 'stock' => 12, 'url' => url('/produto/demo')],
        ['id' => 2, 'title' => 'Auscultadores Bluetooth com ANC', 'image' => 'assets/products/img-2.webp',
         'options' => 'Cor: Branco', 'seller' => 'SomPlus',
         'price' => 42000, 'old' => 68000, 'qty' => 2, 'stock' => 8, 'url' => url('/produto/demo')],
        ['id' => 3, 'title' => 'Arroz Agulha 25kg', 'image' => 'assets/products/img-3.webp',
         'options' => 'Embalagem: saco de 25kg', 'seller' => 'Mercado Central',
         'price' => 38500, 'old' => 45000, 'qty' => 1, 'stock' => 50, 'url' => url('/produto/demo')],
        ['id' => 4, 'title' => 'Kit de Ferramentas 108 peças', 'image' => 'assets/products/img-4.jpeg',
         'options' => null, 'seller' => 'Casa & Obra',
         'price' => 28900, 'old' => 39000, 'qty' => 1, 'stock' => 20, 'url' => url('/produto/demo')],
    ];

    $count    = array_sum(array_column($items, 'qty'));
    $subtotal = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $items));
    $saving   = array_sum(array_map(fn ($i) => (($i['old'] ?? $i['price']) - $i['price']) * $i['qty'], $items));

    /* Sugestões (exemplo) */
    $imgs = array_column($items, 'image');
    $relatedData = [
        ['Capa Protetora Anti-choque',        4500,  6000, '800 vendidos',    'Luanda',   null],
        ['Carregador Rápido 33W USB-C',       7900, 11000, '1 mil+ vendidos', 'Luanda',   'Indicado'],
        ['Powerbank 20000mAh',               13500, 19900, '980 vendidos',    'Luanda',   null],
        ['Óleo Alimentar 5L',                12500, 14000, '5 mil+ vendidos', 'Luanda',   null],
        ['Capacete de Segurança + Luvas',     4800,  6500, '690 vendidos',    'Luanda',   null],
        ['Teclado e Rato Sem Fios',           9500, 14000, '1 mil+ vendidos', 'Luanda',   null],
    ];
    $related = [];
    foreach ($relatedData as $i => $r) {
        $related[] = ['title' => $r[0], 'price' => $r[1], 'old' => $r[2], 'sold' => $r[3],
                      'city' => $r[4], 'tag' => $r[5], 'image' => $imgs[$i % count($imgs)], 'url' => url('/produto/demo')];
    }
@endphp

@section('title', 'Carrinho de compras')

@section('content')
    <main class="home container cart-page">

        <header class="cart-head">
            <h1>Carrinho de compras</h1>
            <ol class="steps" aria-label="Etapas da compra">
                <li class="is-current"><span>1</span> Carrinho</li>
                <li><span>2</span> Entrega</li>
                <li><span>3</span> Pagamento</li>
            </ol>
        </header>

        {{-- Carrinho com artigos --}}
        <div class="cart" data-cart @if (empty($items)) hidden @endif>

            <section class="panel cart__items" aria-label="Artigos do carrinho">
                <header class="cart__bar">
                    <h2>Artigos (<span data-count>{{ $count }}</span>)</h2>
                    <button type="button" class="link-btn" data-clear>
                        <i class="bi bi-trash3"></i> Esvaziar carrinho
                    </button>
                </header>

                <ul class="cart-list" data-cart-list>
                    @foreach ($items as $item)
                        <li class="cart-item"
                            data-item
                            data-price="{{ $item['price'] }}"
                            data-old="{{ $item['old'] ?? $item['price'] }}"
                            data-max="{{ $item['stock'] }}">

                            <a href="{{ $item['url'] }}" class="cart-item__img">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy">
                            </a>

                            <div class="cart-item__info">
                                <a href="{{ $item['url'] }}" class="cart-item__title">{{ $item['title'] }}</a>
                                @if ($item['options'])
                                    <p class="cart-item__meta">{{ $item['options'] }}</p>
                                @endif
                                <p class="cart-item__meta"><i class="bi bi-shop"></i> {{ $item['seller'] }}</p>

                                <div class="cart-item__links">
                                    <button type="button" class="link-btn" data-save aria-pressed="false">
                                        <i class="bi bi-heart"></i> Guardar
                                    </button>
                                    <button type="button" class="link-btn link-btn--danger" data-remove>
                                        <i class="bi bi-trash3"></i> Remover
                                    </button>
                                </div>
                            </div>

                            <div class="cart-item__side">
                                <div class="qty">
                                    <button type="button" data-cart-qty="-1" aria-label="Diminuir quantidade"><i class="bi bi-dash"></i></button>
                                    <input class="cart-qty" type="number" value="{{ $item['qty'] }}" min="1" max="{{ $item['stock'] }}" aria-label="Quantidade">
                                    <button type="button" data-cart-qty="1" aria-label="Aumentar quantidade"><i class="bi bi-plus"></i></button>
                                </div>
                                <div class="cart-item__price">
                                    <strong data-line>{{ $fmt($item['price'] * $item['qty']) }}</strong>
                                    <small>{{ $fmt($item['price']) }} / un.</small>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <a href="/" class="cart__back"><i class="bi bi-arrow-left"></i> Continuar a comprar</a>
            </section>

            <aside class="panel summary" aria-label="Resumo do pedido">
                <h2 class="summary__title">Resumo do pedido</h2>

                <dl class="summary__rows">
                    <div>
                        <dt>Subtotal (<span data-count>{{ $count }}</span> artigos)</dt>
                        <dd data-subtotal>{{ $fmt($subtotal) }}</dd>
                    </div>
                    <div class="summary__coupon-row" data-coupon-row hidden>
                        <dt>Cupão <span data-coupon-code></span></dt>
                        <dd data-coupon-value></dd>
                    </div>
                    <div>
                        <dt>Entrega</dt>
                        <dd>Calculada no checkout</dd>
                    </div>
                </dl>

                <p class="summary__saving" data-saving-row @if ($saving <= 0) hidden @endif>
                    <i class="bi bi-piggy-bank"></i>
                    <span>Estás a poupar <strong data-saving>{{ $fmt($saving) }}</strong></span>
                </p>

                <div class="summary__total">
                    <span>Total</span>
                    <strong data-total>{{ $fmt($subtotal) }}</strong>
                </div>

                {{-- Cupão de demonstração: BEMVINDO10 (10%). Valida no servidor quando ligares ao backend. --}}
                <form class="coupon" data-coupon-form novalidate>
                    <input type="text" name="code" placeholder="Código de cupão" aria-label="Código de cupão" autocomplete="off">
                    <button type="submit" class="btn btn--outline">Aplicar</button>
                </form>
                <p class="form-msg" data-coupon-msg role="status"></p>

                <a href="#" class="btn btn--solid summary__cta">
                    Finalizar compra <i class="bi bi-arrow-right"></i>
                </a>

                <ul class="summary__trust">
                    <li><i class="bi bi-shield-check"></i> Pagamento seguro</li>
                    <li><i class="bi bi-receipt"></i> Fatura legal</li>
                </ul>
            </aside>
        </div>

        {{-- Carrinho vazio --}}
        <section class="panel cart-empty" data-cart-empty @if (!empty($items)) hidden @endif>
            <span class="cart-empty__icon"><i class="bi bi-cart-x"></i></span>
            <h2>O teu carrinho está vazio</h2>
            <p>Explora as ofertas do dia e encontra o que precisas.</p>
            <a href="/" class="btn btn--solid">Ver ofertas <i class="bi bi-arrow-right"></i></a>
        </section>

        @include('components.products._product-section', [
            'title' => 'Também pode gostar', 'icon' => 'bi-stars',
            'color' => 'var(--color-blue)', 'link' => '#',
            'products' => $related,
        ])

        @include('components.products._benefits')
    </main>

    <div class="toast" role="status" aria-live="polite"></div>
@endsection

@push('scripts')
    <script>
    (function () {
        const $  = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => [...r.querySelectorAll(s)];

        const cartEl  = $('[data-cart]');
        const emptyEl = $('[data-cart-empty]');
        const listEl  = $('[data-cart-list]');
        const coupons = { 'BEMVINDO10': 0.10 };      // DEMO: valida no servidor depois
        const state   = { code: '', rate: 0 };

        const fmt = n => String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' Kz';

        /* ---------- Aviso ---------- */
        const toast = $('.toast'); let toastTimer;
        function say(msg) {
            toast.textContent = msg;
            toast.classList.add('is-show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2400);
        }

        /* ---------- Totais ---------- */
        function recalc() {
            let count = 0, subtotal = 0, saving = 0;

            $$('[data-item]').forEach(li => {
                const qty = +$('.cart-qty', li).value || 1;
                const price = +li.dataset.price, old = +li.dataset.old || price;
                count += qty;
                subtotal += price * qty;
                saving += (old - price) * qty;
                $('[data-line]', li).textContent = fmt(price * qty);
            });

            const coupon = Math.round(subtotal * state.rate);

            $$('[data-count]').forEach(e => e.textContent = count);
            $('[data-subtotal]').textContent = fmt(subtotal);
            $('[data-saving]').textContent = fmt(saving);
            $('[data-saving-row]').hidden = saving <= 0;

            const couponRow = $('[data-coupon-row]');
            couponRow.hidden = !coupon;
            $('[data-coupon-code]').textContent = state.code ? '(' + state.code + ')' : '';
            $('[data-coupon-value]').textContent = coupon ? '- ' + fmt(coupon) : '';

            $('[data-total]').textContent = fmt(subtotal - coupon);

            const badge = $('.navbar__badge');
            if (badge) badge.textContent = count;

            const isEmpty = count === 0;
            cartEl.hidden = isEmpty;
            emptyEl.hidden = !isEmpty;
        }

        /* ---------- Quantidade ---------- */
        function setQty(li, value) {
            const input = $('.cart-qty', li), max = +li.dataset.max || 99;
            let v = Math.max(1, Math.floor(+value || 1));
            if (v > max) { v = max; say('Máximo em stock: ' + max); }
            input.value = v;
            recalc();
        }

        listEl.addEventListener('click', e => {
            const li = e.target.closest('[data-item]');
            if (!li) return;

            const step = e.target.closest('[data-cart-qty]');
            if (step) { setQty(li, (+$('.cart-qty', li).value || 1) + +step.dataset.cartQty); return; }

            if (e.target.closest('[data-remove]')) {
                li.classList.add('is-removing');
                setTimeout(() => { li.remove(); recalc(); say('Produto removido do carrinho'); }, 200);
                return;
            }

            const save = e.target.closest('[data-save]');
            if (save) {
                const on = save.classList.toggle('is-active');
                save.setAttribute('aria-pressed', on);
                const i = $('i', save);
                i.classList.toggle('bi-heart', !on);
                i.classList.toggle('bi-heart-fill', on);
                say(on ? 'Guardado na lista de desejos' : 'Removido da lista de desejos');
            }
        });

        listEl.addEventListener('change', e => {
            const input = e.target.closest('.cart-qty');
            if (input) setQty(input.closest('[data-item]'), input.value);
        });

        /* ---------- Esvaziar ---------- */
        $('[data-clear]').addEventListener('click', () => {
            if (!confirm('Esvaziar o carrinho?')) return;
            $$('[data-item]').forEach(li => li.remove());
            recalc();
        });

        /* ---------- Cupão ---------- */
        const form = $('[data-coupon-form]'), msg = $('[data-coupon-msg]');
        form.addEventListener('submit', e => {
            e.preventDefault();
            const code = form.code.value.trim().toUpperCase();
            msg.classList.remove('is-ok');

            if (!code) { msg.textContent = 'Escreve o código do cupão.'; return; }
            if (!(code in coupons)) {
                state.code = ''; state.rate = 0;
                msg.textContent = 'Cupão inválido ou expirado.';
            } else {
                state.code = code; state.rate = coupons[code];
                msg.textContent = 'Cupão aplicado: ' + Math.round(state.rate * 100) + '% de desconto.';
                msg.classList.add('is-ok');
            }
            recalc();
        });

        recalc();
    })();
    </script>
@endpush