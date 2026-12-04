@extends('layouts.dashboard')

@section('title', 'Encomendas')

@section('content')
    @php $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz'; @endphp

    <x-dashboard.page-head title="Encomendas" subtitle="Acompanha todas as encomendas realizadas na plataforma." />

    <div class="dash-card">
        <div class="dash-card__head">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="filter-bar">
                <div class="dash-search filter-search">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Nº da encomenda ou cliente...">
                </div>

                <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">Todos os estados</option>
                    @foreach (['pending' => 'Pendente', 'confirmed' => 'Confirmado', 'processing' => 'Em preparação', 'shipped' => 'Enviado', 'delivered' => 'Entregue', 'cancelled' => 'Cancelado'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="payment" class="form-select filter-select" onchange="this.form.submit()">
                    <option value="">Todos os pagamentos</option>
                    @foreach (['pending' => 'A aguardar', 'paid' => 'Pago', 'failed' => 'Falhado', 'refunded' => 'Reembolsado'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('payment') === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="dash-btn dash-btn--outline dash-btn--sm">Filtrar</button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Encomenda</th>
                        <th>Cliente</th>
                        <th>Artigos</th>
                        <th>Total</th>
                        <th>Pagamento</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <div class="cell-title">
                                    <strong>{{ $order->order_number }}</strong>
                                    <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="cell-title">
                                    <strong>{{ $order->customer_name }}</strong>
                                    <small>{{ $order->user?->email ?? $order->customer_email }}</small>
                                </div>
                            </td>
                            <td>{{ $order->items_count }}</td>
                            <td class="cell-money">{{ $fmt($order->total) }}</td>
                            <td><x-dashboard.status-badge :status="$order->payment_status" :label="$order->payment_label" /></td>
                            <td><x-dashboard.status-badge :status="$order->status" :label="$order->status_label" /></td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="dash-btn dash-btn--outline dash-btn--sm">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="dash-table__empty">Nenhuma encomenda encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 0 18px 18px">
            <x-dashboard.pagination :paginator="$orders" />
        </div>
    </div>
@endsection
