@extends('layouts.dashboard')

@section('title', 'Relatórios')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $maxRevenue = max(1, collect($monthly)->max('revenue'));
        $maxOrders = max(1, collect($monthly)->max('orders'));
    @endphp

    <x-dashboard.page-head title="Relatórios" subtitle="Desempenho da plataforma nos últimos 12 meses.">
        <x-slot:actions>
            <a href="{{ route('admin.dashboard') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Visão geral
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="stats-grid">
        <x-dashboard.stat-card title="Receita total" :value="$fmt($totals['revenue'])" icon="bi-cash-stack" tone="green" hint="Excluindo canceladas" />
        <x-dashboard.stat-card title="Encomendas" :value="number_format($totals['orders'], 0, ',', '.')" icon="bi-bag-check" tone="blue" hint="Todas as encomendas" />
        <x-dashboard.stat-card title="Lojas activas" :value="number_format($totals['stores'], 0, ',', '.')" icon="bi-shop" tone="orange" hint="Aprovadas na plataforma" />
        <x-dashboard.stat-card title="Produtos activos" :value="number_format($totals['products'], 0, ',', '.')" icon="bi-box-seam" tone="yellow" :hint="$totals['users'] . ' utilizadores registados'" />
    </div>

    <x-dashboard.card title="Receita mensal" subtitle="Evolução da receita nos últimos 12 meses">
        @if (collect($monthly)->sum('revenue') > 0)
            <div class="bar-chart">
                @foreach ($monthly as $month)
                    <div class="bar-chart__col" title="{{ $month['label'] }}: {{ $fmt($month['revenue']) }}">
                        <span class="bar-chart__value">{{ $month['revenue'] > 0 ? $fmt($month['revenue']) : '' }}</span>
                        <span class="bar-chart__bar" style="height: {{ max(2, round($month['revenue'] / $maxRevenue * 100)) }}%"></span>
                        <span class="bar-chart__label">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <span class="empty-state__icon"><i class="bi bi-graph-up"></i></span>
                <h3>Sem dados de receita</h3>
                <p>Os relatórios aparecem quando existirem encomendas concluídas.</p>
            </div>
        @endif
    </x-dashboard.card>

    <div class="grid-2" style="margin-top:18px">
        <x-dashboard.card title="Encomendas por mês" subtitle="Volume mensal de encomendas">
            @if (collect($monthly)->sum('orders') > 0)
                <div class="bar-chart">
                    @foreach ($monthly as $month)
                        <div class="bar-chart__col" title="{{ $month['label'] }}: {{ $month['orders'] }} encomendas">
                            <span class="bar-chart__value">{{ $month['orders'] > 0 ? $month['orders'] : '' }}</span>
                            <span class="bar-chart__bar bar-chart__bar--accent" style="height: {{ max(2, round($month['orders'] / $maxOrders * 100)) }}%"></span>
                            <span class="bar-chart__label">{{ $month['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="cell-muted">Sem encomendas registadas.</p>
            @endif
        </x-dashboard.card>

        <x-dashboard.card title="Estado das encomendas" subtitle="Distribuição actual">
            @php
                $statusLabels = [
                    'pending' => 'Pendentes',
                    'confirmed' => 'Confirmadas',
                    'processing' => 'Em preparação',
                    'shipped' => 'Enviadas',
                    'delivered' => 'Entregues',
                    'cancelled' => 'Canceladas',
                ];
                $totalOrders = max(1, (int) $statusBreakdown->sum());
            @endphp

            <div class="progress-list">
                @foreach ($statusLabels as $key => $label)
                    @php $count = (int) ($statusBreakdown[$key] ?? 0); @endphp
                    <div class="progress-list__row">
                        <div class="progress-list__head">
                            <strong>{{ $label }}</strong>
                            <span>{{ $count }} · {{ round($count / $totalOrders * 100) }}%</span>
                        </div>
                        <div class="progress-list__track">
                            <div class="progress-list__fill" style="width: {{ round($count / $totalOrders * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>
    </div>

    <div class="grid-2" style="margin-top:18px">
        <x-dashboard.card title="Lojas com melhor desempenho" subtitle="Receita gerada por loja">
            @if ($topStores->isNotEmpty())
                <div class="table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Loja</th>
                                <th>Produtos</th>
                                <th>Receita</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($topStores as $store)
                                <tr>
                                    <td>
                                        <div class="cell-title">
                                            <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="thumb">
                                            <span>
                                                <strong>{{ $store->name }}</strong>
                                                <small>{{ $store->province }}</small>
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $store->products_count }}</td>
                                    <td class="cell-money">{{ $fmt($store->revenue ?? 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="cell-muted">Ainda não há lojas com vendas.</p>
            @endif
        </x-dashboard.card>

        <x-dashboard.card title="Categorias com mais produtos" subtitle="Produtos activos por categoria">
            @if ($topCategories->isNotEmpty())
                <div class="progress-list">
                    @php $maxCategory = max(1, (int) $topCategories->max('products_count')); @endphp
                    @foreach ($topCategories as $category)
                        <div class="progress-list__row">
                            <div class="progress-list__head">
                                <strong>{{ $category->name }}</strong>
                                <span>{{ $category->products_count }} produtos</span>
                            </div>
                            <div class="progress-list__track">
                                <div class="progress-list__fill progress-list__fill--green" style="width: {{ round($category->products_count / $maxCategory * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="cell-muted">Ainda não há categorias com produtos.</p>
            @endif
        </x-dashboard.card>
    </div>
@endsection
