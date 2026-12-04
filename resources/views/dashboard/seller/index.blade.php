@extends('layouts.dashboard')

@section('title', 'Visão geral')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $maxMonth = max(1, collect($monthly)->max('value'));
    @endphp

    <x-dashboard.page-head
        :title="'Olá, ' . auth()->user()->name"
        subtitle="Acompanha a tua loja, produtos e encomendas.">
        <x-slot:actions>
            <a href="{{ route('seller.products.create') }}" class="dash-btn dash-btn--primary">
                <i class="bi bi-plus-lg"></i> Adicionar produto
            </a>
            <a href="{{ route('seller.store.edit') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-shop"></i> A minha loja
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="stats-grid">
        <x-dashboard.stat-card title="Produtos" :value="$stats['products']" icon="bi-box-seam" tone="blue"
            :hint="$stats['active'] . ' activos · ' . $stats['pending'] . ' pendentes · ' . $stats['rejected'] . ' rejeitados'" />
        <x-dashboard.stat-card title="Encomendas" :value="$stats['orders']" icon="bi-bag-check" tone="orange"
            :hint="$stats['pending_orders'] . ' por processar'" />
        <x-dashboard.stat-card title="Vendas" :value="number_format($stats['sales'], 0, ',', '.')" icon="bi-currency-exchange" tone="green"
            hint="Unidades vendidas" />
        <x-dashboard.stat-card title="Receita" :value="$fmt($stats['revenue'])" icon="bi-graph-up-arrow" tone="purple"
            :hint="$stats['low_stock'] . ' produtos com stock baixo'" />
    </div>

    <div class="grid-2--wide grid-2" style="margin-bottom:18px">
        <x-dashboard.card title="Encomendas recentes" subtitle="Últimas encomendas dos teus clientes">
            <x-slot:actions>
                <a href="{{ route('seller.orders.index') }}" class="link-btn">Ver todas</a>
            </x-slot:actions>

            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Encomenda</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>
                                    <div class="cell-title">
                                        <strong>{{ $order->order_number }}</strong>
                                        <small>{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                </td>
                                <td>{{ $order->customer_name }}</td>
                                <td class="cell-money">{{ $fmt($order->total) }}</td>
                                <td><x-dashboard.status-badge :status="$order->status" :label="$order->status_label" /></td>
                                <td><a href="{{ route('seller.orders.show', $order) }}" class="dash-btn dash-btn--outline dash-btn--sm">Ver</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="dash-table__empty">Ainda não recebeste encomendas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Vendas por mês" subtitle="Receita dos últimos meses">
            @if (collect($monthly)->sum('value') > 0)
                <div class="bar-chart">
                    @foreach ($monthly as $month)
                        <div class="bar-chart__col" title="{{ $month['label'] }}: {{ $fmt($month['value']) }}">
                            <span class="bar-chart__value">{{ $month['value'] > 0 ? $fmt($month['value']) : '' }}</span>
                            <span class="bar-chart__bar" style="height: {{ max(2, round($month['value'] / $maxMonth * 100)) }}%"></span>
                            <span class="bar-chart__label">{{ $month['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-state__icon"><i class="bi bi-graph-up"></i></span>
                    <h3>Sem vendas ainda</h3>
                    <p>Quando receberes encomendas, o histórico mensal aparece aqui.</p>
                </div>
            @endif
        </x-dashboard.card>
    </div>

    <x-dashboard.card title="Produtos com melhor desempenho" subtitle="Mais vendidos na tua loja">
        <x-slot:actions>
            <a href="{{ route('seller.products.index') }}" class="link-btn">Gerir produtos</a>
        </x-slot:actions>

        @if ($topProducts->isNotEmpty())
            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Vendidos</th>
                            <th>Stock</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($topProducts as $product)
                            <tr>
                                <td>
                                    <div class="cell-title">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="thumb">
                                        <span>
                                            <strong>{{ $product->name }}</strong>
                                            <small>{{ $product->category?->name ?? 'Sem categoria' }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td class="cell-money">{{ $fmt($product->price) }}</td>
                                <td>{{ $product->sold_count }}</td>
                                <td>{{ $product->stock }}</td>
                                <td><x-dashboard.status-badge :status="$product->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <span class="empty-state__icon"><i class="bi bi-box-seam"></i></span>
                <h3>Ainda não tens produtos</h3>
                <p>Começa por adicionar o primeiro produto à tua loja.</p>
                <a href="{{ route('seller.products.create') }}" class="dash-btn dash-btn--primary">Adicionar produto</a>
            </div>
        @endif
    </x-dashboard.card>
@endsection
