@extends('layouts.main')

@php
    $fmt = fn ($v) => number_format($v, 0, ',', '.') . ' Kz';
    $count = $items->sum('quantity');
    $total = $subtotal + $shipping;

    $methods = [
        'multicaixa' => ['Multicaixa Express', 'Paga já pela app, sem sair de casa.', 'bi-phone'],
        'transfer'   => ['Transferência bancária', 'Enviamos os dados do IBAN por email.', 'bi-bank'],
        'cash'       => ['Pagamento na entrega', 'Pagas ao receber a encomenda.', 'bi-cash-coin'],
    ];
@endphp

@section('title', 'Finalizar compra')

@section('content')
    <main class="home container cart-page checkout-page">

        <header class="cart-head">
            <h1>Finalizar compra</h1>
            <ol class="steps" aria-label="Etapas da compra">
                <li class="is-done"><span><i class="bi bi-check"></i></span> Carrinho</li>
                <li class="is-current" aria-current="step"><span>2</span> Entrega</li>
                <li><span>3</span> Pagamento</li>
            </ol>
        </header>

        @if ($errors->any())
            <div class="checkout-alert" role="alert">
                <strong>Corrige os seguintes campos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="cart" method="POST" action="{{ route('checkout.store') }}"
              onsubmit="this.querySelector('[type=submit]').disabled = true">
            @csrf

            <div class="checkout-form">

                {{-- Contacto --}}
                <section class="panel co-group" aria-labelledby="co-contact">
                    <h2 class="co-group__title" id="co-contact"><i class="bi bi-person"></i> Contacto</h2>

                    <label class="field @error('customer_name') has-error @enderror">
                        <span>Nome completo</span>
                        <input type="text" name="customer_name" autocomplete="name"
                               value="{{ old('customer_name', auth()->user()->name) }}" required>
                        @error('customer_name') <small class="field__error">{{ $message }}</small> @enderror
                    </label>

                    <div class="co-row">
                        <label class="field @error('customer_email') has-error @enderror">
                            <span>Email</span>
                            <input type="email" name="customer_email" autocomplete="email"
                                   value="{{ old('customer_email', auth()->user()->email) }}" required>
                            @error('customer_email') <small class="field__error">{{ $message }}</small> @enderror
                        </label>

                        <label class="field @error('customer_phone') has-error @enderror">
                            <span>Telefone</span>
                            <input type="tel" name="customer_phone" autocomplete="tel" inputmode="tel"
                                   value="{{ old('customer_phone', auth()->user()->phone) }}"
                                   placeholder="+244 9XX XXX XXX" required>
                            @error('customer_phone') <small class="field__error">{{ $message }}</small> @enderror
                        </label>
                    </div>
                </section>

                {{-- Morada --}}
                <section class="panel co-group" aria-labelledby="co-address">
                    <h2 class="co-group__title" id="co-address"><i class="bi bi-geo-alt"></i> Morada de entrega</h2>

                    <div class="co-row">
                        <label class="field @error('province') has-error @enderror">
                            <span>Província</span>
                            <input type="text" name="province" autocomplete="address-level1"
                                   value="{{ old('province') }}" placeholder="Ex.: Luanda" required>
                            @error('province') <small class="field__error">{{ $message }}</small> @enderror
                        </label>

                        <label class="field @error('municipality') has-error @enderror">
                            <span>Município</span>
                            <input type="text" name="municipality" autocomplete="address-level2"
                                   value="{{ old('municipality') }}" placeholder="Ex.: Belas" required>
                            @error('municipality') <small class="field__error">{{ $message }}</small> @enderror
                        </label>
                    </div>

                    <label class="field @error('address') has-error @enderror">
                        <span>Endereço completo</span>
                        <input type="text" name="address" autocomplete="street-address"
                               value="{{ old('address') }}" placeholder="Rua, número, bairro, ponto de referência" required>
                        @error('address') <small class="field__error">{{ $message }}</small> @enderror
                    </label>

                    <label class="field @error('notes') has-error @enderror">
                        <span>Notas para o vendedor <small>(opcional)</small></span>
                        <textarea name="notes" rows="3" maxlength="1000"
                                  placeholder="Ex.: ligar antes de chegar">{{ old('notes') }}</textarea>
                        @error('notes') <small class="field__error">{{ $message }}</small> @enderror
                    </label>
                </section>

                {{-- Pagamento --}}
                <fieldset class="panel co-group">
                    <legend class="co-group__title"><i class="bi bi-wallet2"></i> Método de pagamento</legend>

                    <div class="pay-options">
                        @foreach ($methods as $value => [$label, $hint, $icon])
                            <label class="pay-option">
                                <input type="radio" name="payment_method" value="{{ $value }}"
                                       @checked(old('payment_method', 'multicaixa') === $value)>
                                <span class="pay-option__icon"><i class="bi {{ $icon }}"></i></span>
                                <span class="pay-option__text">
                                    <strong>{{ $label }}</strong>
                                    <small>{{ $hint }}</small>
                                </span>
                                <span class="pay-option__check"><i class="bi bi-check"></i></span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method') <small class="field__error">{{ $message }}</small> @enderror
                </fieldset>
            </div>

            {{-- Resumo --}}
            <aside class="panel summary" aria-label="Resumo do pedido">
                <h2 class="summary__title">Resumo do pedido</h2>

                <ul class="co-items">
                    @foreach ($items as $item)
                        <li class="co-item">
                            <span class="co-item__name">
                                <span class="co-item__qty">{{ $item['quantity'] }}×</span>{{ $item['product']->name }}
                            </span>
                            <strong>{{ $fmt($item['line_total']) }}</strong>
                        </li>
                    @endforeach
                </ul>

                <dl class="summary__rows">
                    <div>
                        <dt>Subtotal ({{ $count }} {{ $count === 1 ? 'artigo' : 'artigos' }})</dt>
                        <dd>{{ $fmt($subtotal) }}</dd>
                    </div>
                    <div>
                        <dt>Entrega</dt>
                        <dd class="{{ $shipping > 0 ? '' : 'summary__free' }}">
                            {{ $shipping > 0 ? $fmt($shipping) : 'Grátis em Luanda' }}
                        </dd>
                    </div>
                </dl>

                <div class="summary__total">
                    <span>Total</span>
                    <strong>{{ $fmt($total) }}</strong>
                </div>

                <p class="summary__note">
                    <i class="bi bi-truck"></i>
                    Entrega grátis em Luanda. As outras províncias pagam uma taxa fixa, que já aparece no total.
                </p>

                <button type="submit" class="btn btn--solid summary__cta">
                    Confirmar encomenda <i class="bi bi-check2"></i>
                </button>

                <a href="{{ route('cart.index') }}" class="btn btn--outline summary__cta">
                    Voltar ao carrinho
                </a>
            </aside>
        </form>
    </main>
@endsection