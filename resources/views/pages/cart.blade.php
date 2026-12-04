@extends('layouts.main')

@php
    $fmt = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';
    $count = $items->sum('quantity');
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

        @if ($items->isNotEmpty())
            <div class="cart">

                <section class="panel cart__items" aria-label="Artigos do carrinho">
                    <header class="cart__bar">
                        <h2>Artigos (<span>{{ $count }}</span>)</h2>
                        <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Esvaziar o carrinho?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="link-btn">
                                <i class="bi bi-trash3"></i> Esvaziar carrinho
                            </button>
                        </form>
                    </header>

                    <ul class="cart-list">
                        @foreach ($items as $item)
                            @php
                                $product = $item['product'];
                                $quantity = $item['quantity'];
                            @endphp

                            <li class="cart-item"
                                data-item
                                data-price="{{ (float) $product->price }}"
                                data-old="{{ (float) ($product->compare_price ?? $product->price) }}"
                                data-max="{{ $product->stock }}">

                                <a href="{{ route('products.show', $product) }}" class="cart-item__img">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                                </a>

                                <div class="cart-item__info">
                                    <a href="{{ route('products.show', $product) }}" class="cart-item__title">{{ $product->name }}</a>
                                    <p class="cart-item__meta"><i class="bi bi-shop"></i> {{ $product->store?->name }}</p>

                                    <div class="cart-item__links">
                                        @auth
                                            <form method="POST" action="{{ route('favorites.toggle', $product) }}">
                                                @csrf
                                                <button type="submit" class="link-btn">
                                                    <i class="bi bi-heart"></i> Guardar
                                                </button>
                                            </form>
                                        @endauth

                                        <form method="POST" action="{{ route('cart.remove', $product) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-btn link-btn--danger">
                                                <i class="bi bi-trash3"></i> Remover
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="cart-item__side">
                                    <form method="POST" action="{{ route('cart.update', $product) }}" data-qty-form>
                                        @csrf
                                        @method('PATCH')
                                        <div class="qty">
                                            <button type="button" data-cart-qty="-1" aria-label="Diminuir quantidade"><i class="bi bi-dash"></i></button>
                                            <input class="cart-qty" name="quantity" type="number" value="{{ $quantity }}"
                                                   min="1" max="{{ $product->stock }}" aria-label="Quantidade">
                                            <button type="button" data-cart-qty="1" aria-label="Aumentar quantidade"><i class="bi bi-plus"></i></button>
                                        </div>
                                    </form>

                                    <div class="cart-item__price">
                                        <strong data-line>{{ $fmt((float) $product->price * $quantity) }}</strong>
                                        <small>{{ $fmt((float) $product->price) }} / un.</small>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('products.index') }}" class="cart__back"><i class="bi bi-arrow-left"></i> Continuar a comprar</a>
                </section>

                <aside class="panel summary" aria-label="Resumo do pedido">
                    <h2 class="summary__title">Resumo do pedido</h2>

                    <dl class="summary__rows">
                        <div>
                            <dt>Subtotal (<span data-count>{{ $count }}</span> artigos)</dt>
                            <dd data-subtotal>{{ $fmt($subtotal) }}</dd>
                        </div>
                        <div>
                            <dt>Entrega</dt>
                            <dd>Calculada no checkout</dd>
                        </div>
                    </dl>

                    @if ($saving > 0)
                        <p class="summary__saving" data-saving-row>
                            <i class="bi bi-piggy-bank"></i>
                            <span>Estás a poupar <strong data-saving>{{ $fmt($saving) }}</strong></span>
                        </p>
                    @endif

                    <div class="summary__total">
                        <span>Total</span>
                        <strong data-total>{{ $fmt($subtotal) }}</strong>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn btn--solid summary__cta">
                            Finalizar compra <i class="bi bi-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn--solid summary__cta">
                            Entrar para finalizar <i class="bi bi-arrow-right"></i>
                        </a>
                    @endauth

                    <ul class="summary__trust">
                        <li><i class="bi bi-shield-check"></i> Pagamento seguro</li>
                        <li><i class="bi bi-receipt"></i> Fatura legal</li>
                    </ul>
                </aside>
            </div>
        @else
            <section class="panel cart-empty">
                <span class="cart-empty__icon"><i class="bi bi-cart-x"></i></span>
                <h2>O teu carrinho está vazio</h2>
                <p>Explora as ofertas do dia e encontra o que precisas.</p>
                <a href="{{ route('products.index') }}" class="btn btn--solid">Ver produtos <i class="bi bi-arrow-right"></i></a>
            </section>
        @endif

        @if (! empty($related))
            @include('components.products._product-section', [
                'title' => 'Também pode gostar', 'icon' => 'bi-stars',
                'color' => 'var(--color-blue)', 'link' => route('products.index'),
                'products' => $related,
            ])
        @endif

        @include('components.products._benefits')
    </main>
@endsection

@push('scripts')
    <script>
    (function () {
        const $  = (s, r = document) => r.querySelector(s);
        const $$ = (s, r = document) => [...r.querySelectorAll(s)];

        const fmt = n => String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ' Kz';
        const itemByEl = el => el.closest('[data-item]');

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

            $$('[data-count]').forEach(e => e.textContent = count);
            const sub = $('[data-subtotal]');
            const totalEl = $('[data-total]');
            const saveEl = $('[data-saving]');
            if (sub) sub.textContent = fmt(subtotal);
            if (totalEl) totalEl.textContent = fmt(subtotal);
            if (saveEl) saveEl.textContent = fmt(saving);
        }

        document.addEventListener('click', e => {
            const step = e.target.closest('[data-cart-qty]');
            if (!step) return;

            const li = itemByEl(step);
            if (!li) return;

            const input = $('.cart-qty', li);
            const max = +li.dataset.max || 99;
            let value = Math.max(1, Math.min(max, (+input.value || 1) + +step.dataset.cartQty));
            input.value = value;
            recalc();

            const form = input.closest('form');
            if (form) form.requestSubmit();
        });

        $$('[data-qty-form]').forEach(form => {
            const input = $('.cart-qty', form);
            if (!input) return;

            input.addEventListener('change', () => {
                const max = +input.closest('[data-item]').dataset.max || 99;
                input.value = Math.max(1, Math.min(max, +input.value || 1));
                recalc();
                form.requestSubmit();
            });
        });

        recalc();
    })();
    </script>
@endpush
