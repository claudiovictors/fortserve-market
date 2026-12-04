@extends('layouts.dashboard')

@section('title', 'Encomenda ' . $order->order_number)

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head :title="'Encomenda ' . $order->order_number" :subtitle="'Recebida em ' . $order->created_at->format('d/m/Y H:i')">
        <x-slot:actions>
            <a href="{{ route('seller.orders.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <x-dashboard.status-badge :status="$order->status" :label="$order->status_label" />
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Artigos da tua loja" :subtitle="$order->items->sum('quantity') . ' artigo(s)'">
                <ul class="dash-order-list">
                    @foreach ($order->items as $item)
                        <li class="dash-order-item">
                            <a href="{{ $item->product ? route('products.show', $item->product) : '#' }}" class="dash-order-item__media">
                                <img src="{{ $item->product?->image_url ?? asset('assets/products/img-1.webp') }}" alt="{{ $item->product_name }}">
                            </a>

                            <div class="dash-order-item__body">
                                <a href="{{ $item->product ? route('products.show', $item->product) : '#' }}" class="dash-order-item__title">
                                    {{ $item->product_name }}
                                </a>
                                <small>{{ $item->sku ? 'Ref. ' . $item->sku : 'Sem referência' }}</small>
                                <span>{{ $item->quantity }} × {{ $fmt($item->unit_price) }}</span>
                            </div>

                            <strong class="dash-order-item__total">{{ $fmt($item->subtotal) }}</strong>
                        </li>
                    @endforeach
                </ul>

                <dl class="summary-section" style="margin-top:16px">
                    <div><dt>Total da loja</dt><dd class="dash-total">{{ $fmt($order->items->sum('subtotal')) }}</dd></div>
                </dl>
            </x-dashboard.card>

            <div class="grid-2">
                <x-dashboard.card title="Cliente">
                    <dl class="detail-list">
                        <div><dt>Nome</dt><dd>{{ $order->customer_name }}</dd></div>
                        <div><dt>Telefone</dt><dd>{{ $order->customer_phone }}</dd></div>
                        <div><dt>Email</dt><dd>{{ $order->customer_email }}</dd></div>
                        <div><dt>Conta</dt><dd>{{ $order->user?->email ?? '—' }}</dd></div>
                    </dl>
                </x-dashboard.card>

                <x-dashboard.card title="Entrega">
                    <dl class="detail-list">
                        <div><dt>Província</dt><dd>{{ $order->province }}</dd></div>
                        <div><dt>Município</dt><dd>{{ $order->municipality }}</dd></div>
                        <div><dt>Endereço</dt><dd>{{ $order->address }}</dd></div>
                        <div><dt>Notas</dt><dd>{{ $order->notes ?: '—' }}</dd></div>
                    </dl>
                </x-dashboard.card>
            </div>
        </div>

        <div class="stack">
            <x-dashboard.card title="Actualizar estado">
                <form method="POST" action="{{ route('seller.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-field">
                        <label class="form-label" for="status">Estado da encomenda</label>
                        <select class="form-select" id="status" name="status" required>
                            @foreach (['pending' => 'Pendente', 'confirmed' => 'Confirmado', 'processing' => 'Em preparação', 'shipped' => 'Enviado', 'delivered' => 'Entregue', 'cancelled' => 'Cancelado'] as $value => $label)
                                <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <p class="form-hint" style="margin-top:8px">
                        O cliente recebe uma notificação sempre que alterares o estado.
                    </p>

                    <div class="form-actions">
                        <button type="submit" class="dash-btn dash-btn--primary dash-btn--block">
                            <i class="bi bi-check2"></i> Guardar estado
                        </button>
                    </div>
                </form>
            </x-dashboard.card>

            <x-dashboard.card title="Pagamento">
                <dl class="detail-list">
                    <div><dt>Método</dt><dd>{{ ucfirst($order->payment_method ?? '—') }}</dd></div>
                    <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$order->payment_status" :label="$order->payment_label" /></dd></div>
                    <div><dt>Total da encomenda</dt><dd>{{ $fmt($order->total) }}</dd></div>
                </dl>
                <p class="form-hint" style="margin-top:10px">
                    O pagamento é gerido pela plataforma. O valor da tua loja corresponde aos artigos acima.
                </p>
            </x-dashboard.card>
        </div>
    </div>
@endsection
