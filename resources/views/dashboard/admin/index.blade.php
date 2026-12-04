@extends('layouts.dashboard')

@section('title', 'Visão geral')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $maxMonth = max(1, collect($monthly)->max('value'));
    @endphp

    <x-dashboard.page-head
        title="Visão geral"
        subtitle="Resumo em tempo real da plataforma Fortserve Market.">
        <x-slot:actions>
            <a href="{{ route('admin.store-applications.index', ['status' => 'pending']) }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-clipboard-check"></i> Pedidos pendentes
            </a>
            <a href="{{ route('admin.reports.index') }}" class="dash-btn dash-btn--primary">
                <i class="bi bi-graph-up-arrow"></i> Relatórios
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="stats-grid">
        <x-dashboard.stat-card title="Utilizadores" :value="number_format($stats['users'], 0, ',', '.')" icon="bi-people" tone="blue" :hint="$stats['customers'].' clientes · '.$stats['sellers'].' vendedores'" />
        <x-dashboard.stat-card title="Lojas aprovadas" :value="$stats['stores_approved']" icon="bi-shop" tone="green" :hint="$stats['stores_pending'].' em análise · '.$stats['stores_rejected'].' rejeitadas'" />
        <x-dashboard.stat-card title="Produtos activos" :value="$stats['products_active']" icon="bi-box-seam" tone="orange" :hint="$stats['products_pending'].' à espera de aprovação'" />
        <x-dashboard.stat-card title="Vendas totais" :value="$fmt($stats['sales'])" icon="bi-cash-stack" tone="yellow" :hint="$stats['orders'].' encomendas registadas'" />
    </div>

    <div class="grid-2--wide grid-2" style="margin-bottom:18px">
        <x-dashboard.card title="Vendas dos últimos 6 meses" subtitle="Total facturado por mês">
            <div class="bar-chart">
                @foreach ($monthly as $month)
                    @php $height = max(3, round(($month['value'] / $maxMonth) * 100)); @endphp
                    <div class="bar-chart__col">
                        <span class="bar-chart__value">{{ number_format($month['value'] / 1000, 0, ',', '.') }}k</span>
                        <span class="bar-chart__bar" style="height: {{ $height }}%"></span>
                        <span class="bar-chart__label">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="Pedidos de loja recentes" subtitle="Últimas candidaturas de vendedores">
            <x-slot:actions>
                <a href="{{ route('admin.store-applications.index') }}" class="link-btn">Ver todos</a>
            </x-slot:actions>

            <div class="activity-list">
                @forelse ($recentApplications as $application)
                    <a href="{{ route('admin.store-applications.show', $application) }}" class="activity">
                        <span class="activity__icon activity__icon--orange"><i class="bi bi-shop"></i></span>
                        <span class="activity__body">
                            <strong>{{ $application->store_name }}</strong>
                            <small>{{ $application->user?->name }} · {{ $application->province }}</small>
                            <time>{{ $application->created_at->diffForHumans() }}</time>
                        </span>
                        <x-dashboard.status-badge :status="$application->status" />
                    </a>
                @empty
                    <div class="empty-state">
                        <span class="empty-state__icon"><i class="bi bi-clipboard-check"></i></span>
                        <h3>Sem pedidos recentes</h3>
                        <p>Quando um cliente pedir para abrir loja, aparece aqui.</p>
                    </div>
                @endforelse
            </div>
        </x-dashboard.card>
    </div>

    <div class="grid-2" style="margin-bottom:18px">
        <x-dashboard.card title="Encomendas recentes" subtitle="Últimas compras na plataforma" class="dash-card__body--flush">
            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Encomenda</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="cell-title"><strong>{{ $order->order_number }}</strong><small>{{ $order->created_at->format('d/m/Y H:i') }}</small></a></td>
                                <td>{{ $order->customer_name }}</td>
                                <td class="cell-money">{{ $fmt($order->total) }}</td>
                                <td><x-dashboard.status-badge :status="$order->status" :label="$order->status_label" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="dash-table__empty">Ainda não existem encomendas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-dashboard.card>

        <div class="stack">
            <x-dashboard.card title="Novos utilizadores" subtitle="Registos mais recentes">
                <div class="activity-list">
                    @forelse ($recentUsers as $user)
                        <a href="{{ route('admin.users.show', $user) }}" class="activity">
                            <span class="activity__icon"><i class="bi bi-person"></i></span>
                            <span class="activity__body">
                                <strong>{{ $user->name }}</strong>
                                <small>{{ $user->email }}</small>
                                <time>{{ $user->created_at->diffForHumans() }}</time>
                            </span>
                            <x-dashboard.status-badge :status="$user->role" />
                        </a>
                    @empty
                        <div class="empty-state"><p>Sem utilizadores.</p></div>
                    @endforelse
                </div>
            </x-dashboard.card>

            <x-dashboard.card title="Categorias com mais produtos" subtitle="Catálogo activo por categoria">
                <div class="progress-list">
                    @php $maxCat = max(1, $topCategories->max('products_count')); @endphp
                    @foreach ($topCategories as $category)
                        <div class="progress-list__row">
                            <div class="progress-list__head">
                                <strong>{{ $category->name }}</strong>
                                <span>{{ $category->products_count }} produtos</span>
                            </div>
                            <div class="progress-list__track">
                                <div class="progress-list__fill" style="width: {{ round(($category->products_count / $maxCat) * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                    @if ($topCategories->isEmpty())
                        <p class="cell-muted">Sem categorias registadas.</p>
                    @endif
                </div>
            </x-dashboard.card>
        </div>
    </div>
@endsection
