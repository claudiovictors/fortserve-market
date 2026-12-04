@extends('layouts.dashboard')

@section('title', 'Encomenda ' . $order->order_number)

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head :title="'Encomenda ' . $order->order_number" :subtitle="'Criada em ' . $order->created_at->format('d/m/Y H:i')">
        <x-slot:actions>
            <a href="{{ route('admin.orders.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <x-dashboard.status-badge :status="$order->status" :label="$order->status_label" />
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Artigos" :subtitle="$order->items->sum('quantity') . ' artigo(s)'">
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Loja</th>
                                <th>Preço</th>
                                <th>Qtd.</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="cell-title">
                                            <img src="{{ $item->product?->image_url ?? asset('assets/products/img-1.webp') }}"
                                                 alt="{{ $item->product_name }}" class="thumb">
                                            <span>
                                                <strong>{{ $item->product_name }}</strong>
                                                <small>{{ $item->sku ?: 'Sem referência' }}</small>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($item->store)
                                            <a href="{{ route('admin.stores.show', $item->store) }}" class="link-btn">{{ $item->store->name }}</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="cell-money">{{ $fmt($item->unit_price) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="cell-money">{{ $fmt($item->subtotal) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-dashboard.card>

            <div class="grid-2">
                <x-dashboard.card title="Cliente">
                    <dl class="detail-list">
                        <div><dt>Nome</dt><dd>{{ $order->customer_name }}</dd></div>
                        <div><dt>Email</dt><dd>{{ $order->customer_email }}</dd></div>
                        <div><dt>Telefone</dt><dd>{{ $order->customer_phone }}</dd></div>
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
            <x-dashboard.card title="Resumo">
                <dl class="summary-section">
                    <div><dt>Subtotal</dt><dd>{{ $fmt($order->subtotal) }}</dd></div>
                    <div><dt>Entrega</dt><dd>{{ (float) $order->shipping_fee > 0 ? $fmt($order->shipping_fee) : 'Grátis' }}</dd></div>
                    <div><dt>Desconto</dt><dd>{{ (float) $order->discount > 0 ? '- ' . $fmt($order->discount) : '—' }}</dd></div>
                    <div><dt>Total</dt><dd class="dash-total">{{ $fmt($order->total) }}</dd></div>
                </dl>

                <dl class="detail-list" style="margin-top:12px">
                    <div><dt>Método</dt><dd>{{ ucfirst($order->payment_method ?? '—') }}</dd></div>
                    <div><dt>Pagamento</dt><dd><x-dashboard.status-badge :status="$order->payment_status" :label="$order->payment_label" /></dd></div>
                </dl>
            </x-dashboard.card>

            <x-dashboard.card title="Actualizar encomenda">
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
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

                    <div class="form-field">
                        <label class="form-label" for="payment_status">Estado do pagamento</label>
                        <select class="form-select" id="payment_status" name="payment_status" required>
                            @foreach (['pending' => 'A aguardar pagamento', 'paid' => 'Pago', 'failed' => 'Falhado', 'refunded' => 'Reembolsado'] as $value => $label)
                                <option value="{{ $value }}" @selected($order->payment_status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="dash-btn dash-btn--primary dash-btn--block">Guardar alterações</button>
                    </div>
                </form>
            </x-dashboard.card>
        </div>
    </div>
@endsection
