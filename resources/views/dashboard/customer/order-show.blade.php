@extends('layouts.dashboard')

@section('title', 'Encomenda ' . $order->order_number)

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head :title="'Encomenda ' . $order->order_number" :subtitle="'Realizada em ' . $order->created_at->format('d/m/Y H:i')">
        <x-slot:actions>
            <a href="{{ route('orders.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <x-dashboard.status-badge :status="$order->status" :label="$order->status_label" />
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Artigos" :subtitle="$order->items->sum('quantity') . ' artigo(s)'">
                <ul class="dash-order-list">
                    @foreach ($order->items as $item)
                        <li class="dash-order-item">
                            <a href="{{ $item->product ? route('products.show', $item->product) : '#' }}" class="dash-order-item__media">
                                <img src="{{ $item->product?->image_url ?? asset('assets/products/img-1.webp') }}"
                                     alt="{{ $item->product_name }}">
                            </a>

                            <div class="dash-order-item__body">
                                <a href="{{ $item->product ? route('products.show', $item->product) : '#' }}" class="dash-order-item__title">
                                    {{ $item->product_name }}
                                </a>
                                <small>
                                    {{ $item->store?->name ?? 'Loja' }}
                                    @if ($item->sku) · Ref. {{ $item->sku }} @endif
                                </small>
                                <span>{{ $item->quantity }} × {{ $fmt($item->unit_price) }}</span>
                            </div>

                            <strong class="dash-order-item__total">{{ $fmt($item->subtotal) }}</strong>
                        </li>
                    @endforeach
                </ul>
            </x-dashboard.card>

            <div class="grid-2">
                <x-dashboard.card title="Entrega">
                    <dl class="detail-list">
                        <div><dt>Destinatário</dt><dd>{{ $order->customer_name }}</dd></div>
                        <div><dt>Telefone</dt><dd>{{ $order->customer_phone }}</dd></div>
                        <div><dt>Email</dt><dd>{{ $order->customer_email }}</dd></div>
                        <div><dt>Província</dt><dd>{{ $order->province }}</dd></div>
                        <div><dt>Município</dt><dd>{{ $order->municipality }}</dd></div>
                        <div><dt>Endereço</dt><dd>{{ $order->address }}</dd></div>
                    </dl>
                    @if ($order->notes)
                        <p class="cell-muted" style="margin-top:12px"><strong>Notas:</strong> {{ $order->notes }}</p>
                    @endif
                </x-dashboard.card>

                <x-dashboard.card title="Pagamento">
                    <dl class="detail-list">
                        <div><dt>Método</dt><dd>{{ ucfirst($order->payment_method ?? '—') }}</dd></div>
                        <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$order->payment_status" :label="$order->payment_label" /></dd></div>
                        <div><dt>Subtotal</dt><dd>{{ $fmt($order->subtotal) }}</dd></div>
                        <div><dt>Entrega</dt><dd>{{ (float) $order->shipping_fee > 0 ? $fmt($order->shipping_fee) : 'Grátis' }}</dd></div>
                        <div><dt>Desconto</dt><dd>{{ (float) $order->discount > 0 ? '- ' . $fmt($order->discount) : '—' }}</dd></div>
                    </dl>
                </x-dashboard.card>
            </div>
        </div>

        <div class="stack">
            <x-dashboard.card title="Resumo">
                <dl class="summary-section">
                    <dt>Total da encomenda</dt>
                    <dd class="dash-total">{{ $fmt($order->total) }}</dd>
                </dl>

                @if ($order->status === \App\Models\Order::STATUS_PENDING)
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" style="margin-top:16px"
                          onsubmit="return confirm('Cancelar esta encomenda?')">
                        @csrf
                        <button type="submit" class="dash-btn dash-btn--danger dash-btn--block">
                            <i class="bi bi-x-circle"></i> Cancelar encomenda
                        </button>
                    </form>
                @endif

                <a href="{{ route('products.index') }}" class="dash-btn dash-btn--outline dash-btn--block" style="margin-top:10px">
                    Continuar a comprar
                </a>
            </x-dashboard.card>

            <x-dashboard.card title="Ajuda">
                <p class="cell-muted">
                    Se tiveres alguma dúvida sobre esta encomenda, contacta a loja através dos dados apresentados no produto.
                </p>
            </x-dashboard.card>
        </div>
    </div>
@endsection
