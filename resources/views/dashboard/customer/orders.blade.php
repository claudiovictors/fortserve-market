@extends('layouts.dashboard')

@section('title', 'Minhas compras')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $tabs = [
            '' => 'Todas',
            'pending' => 'Pendentes',
            'confirmed' => 'Confirmadas',
            'processing' => 'Em preparação',
            'shipped' => 'Enviadas',
            'delivered' => 'Entregues',
            'cancelled' => 'Canceladas',
        ];
    @endphp

    <x-dashboard.page-head title="Minhas compras" subtitle="Consulta o histórico e o estado de cada encomenda.">
        <x-slot:actions>
            <a href="{{ route('products.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-bag"></i> Continuar a comprar
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="dash-tabs" role="tablist" aria-label="Filtrar encomendas">
        @foreach ($tabs as $value => $label)
            <a href="{{ route('orders.index', $value ? ['status' => $value] : []) }}"
               class="dash-tab {{ (string) request('status', '') === $value ? 'is-active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="dash-card">
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Encomenda</th>
                        <th>Data</th>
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
                                    <small>{{ $order->province }} · {{ $order->municipality }}</small>
                                </div>
                            </td>
                            <td class="cell-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->items->sum('quantity') }}</td>
                            <td class="cell-money">{{ $fmt($order->total) }}</td>
                            <td><x-dashboard.status-badge :status="$order->payment_status" :label="$order->payment_label" /></td>
                            <td><x-dashboard.status-badge :status="$order->status" :label="$order->status_label" /></td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="dash-btn dash-btn--outline dash-btn--sm">
                                    Detalhes
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="dash-table__empty">
                                Nenhuma encomenda encontrada.
                                <a href="{{ route('products.index') }}">Explorar produtos</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-dashboard.pagination :paginator="$orders" />
    </div>
@endsection
