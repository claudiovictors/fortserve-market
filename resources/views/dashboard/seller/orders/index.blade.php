@extends('layouts.dashboard')

@section('title', 'Encomendas')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $status = request('status', '');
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

    <x-dashboard.page-head title="Encomendas" subtitle="Encomendas que incluem produtos da tua loja.">
        <x-slot:actions>
            <a href="{{ route('seller.dashboard') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Visão geral
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="dash-tabs">
        @foreach ($tabs as $value => $label)
            <a href="{{ route('seller.orders.index', $value ? ['status' => $value] : []) }}"
               class="dash-tab {{ $status === $value ? 'is-active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="dash-card">
        <div class="table-wrap">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Encomenda</th>
                        <th>Cliente</th>
                        <th>Artigos da loja</th>
                        <th>Valor da loja</th>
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
                                    <small>{{ $order->customer_phone }}</small>
                                </div>
                            </td>
                            <td>{{ $order->items->sum('quantity') }}</td>
                            <td class="cell-money">{{ $fmt($order->items->sum('subtotal')) }}</td>
                            <td><x-dashboard.status-badge :status="$order->payment_status" :label="$order->payment_label" /></td>
                            <td><x-dashboard.status-badge :status="$order->status" :label="$order->status_label" /></td>
                            <td>
                                <a href="{{ route('seller.orders.show', $order) }}" class="dash-btn dash-btn--outline dash-btn--sm">Ver</a>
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
