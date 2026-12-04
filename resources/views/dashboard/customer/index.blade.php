@extends('layouts.dashboard')

@section('title', 'Visão geral')

@section('content')
    @php
        $fmt = fn ($v) => number_format((float) $v, 0, ',', '.') . ' Kz';
        $application = $application ?? null;
    @endphp

    <x-dashboard.page-head
        :title="'Olá, ' . auth()->user()->name"
        subtitle="Acompanha as tuas compras, favoritos e o estado da tua loja.">
        <x-slot:actions>
            <a href="{{ route('products.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-bag"></i> Explorar produtos
            </a>
            @if ($application?->isPending())
                <a href="{{ route('store-application.status') }}" class="dash-btn dash-btn--primary">
                    <i class="bi bi-hourglass-split"></i> Estado do pedido
                </a>
            @elseif (! auth()->user()->hasApprovedStore())
                <a href="{{ route('store-application.create') }}" class="dash-btn dash-btn--primary">
                    <i class="bi bi-shop"></i> Abrir loja
                </a>
            @endif
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="stats-grid">
        <x-dashboard.stat-card title="Encomendas" :value="$stats['orders']" icon="bi-bag-check" tone="blue" hint="Total de compras realizadas" />
        <x-dashboard.stat-card title="Em andamento" :value="$stats['pending']" icon="bi-truck" tone="yellow" hint="A aguardar entrega" />
        <x-dashboard.stat-card title="Entregues" :value="$stats['delivered']" icon="bi-check2-circle" tone="green" hint="Compras concluídas" />
        <x-dashboard.stat-card title="Total gasto" :value="$fmt($stats['spent'])" icon="bi-cash-stack" tone="orange" :hint="$stats['favorites'] . ' produtos favoritos'" />
    </div>

    <div class="grid-2--wide grid-2" style="margin-bottom:18px">
        <x-dashboard.card title="Encomendas recentes" subtitle="Últimas compras na plataforma">
            <x-slot:actions>
                <a href="{{ route('orders.index') }}" class="link-btn">Ver todas</a>
            </x-slot:actions>

            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Encomenda</th>
                            <th>Artigos</th>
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
                                <td>{{ $order->items->sum('quantity') }}</td>
                                <td class="cell-money">{{ $fmt($order->total) }}</td>
                                <td><x-dashboard.status-badge :status="$order->status" :label="$order->status_label" /></td>
                                <td><a href="{{ route('orders.show', $order) }}" class="dash-btn dash-btn--outline dash-btn--sm">Ver</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="dash-table__empty">
                                    Ainda não fizeste nenhuma compra.
                                    <a href="{{ route('products.index') }}">Explorar produtos</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-dashboard.card>

        <x-dashboard.card title="A minha loja" subtitle="Pedido de vendedor">
            @if (auth()->user()->hasApprovedStore())
                <div class="empty-state">
                    <span class="empty-state__icon"><i class="bi bi-shop"></i></span>
                    <h3>Loja aprovada</h3>
                    <p>Já podes gerir os teus produtos e encomendas na área de vendedor.</p>
                    <a href="{{ route('seller.dashboard') }}" class="dash-btn dash-btn--primary">Ir para a loja</a>
                </div>
            @elseif (! $application)
                <div class="empty-state">
                    <span class="empty-state__icon"><i class="bi bi-shop-window"></i></span>
                    <h3>Vende na Fortserve</h3>
                    <p>Cria a tua loja em três passos e chega a milhares de clientes.</p>
                    <a href="{{ route('store-application.create') }}" class="dash-btn dash-btn--primary">
                        Começar pedido <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            @else
                <dl class="detail-list">
                    <div><dt>Loja</dt><dd>{{ $application->store_name }}</dd></div>
                    <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$application->status" /></dd></div>
                    <div><dt>Submetido</dt><dd>{{ $application->submitted_at?->format('d/m/Y H:i') ?? $application->created_at->format('d/m/Y H:i') }}</dd></div>
                </dl>

                @if ($application->isRejected() && $application->rejection_reason)
                    <div class="dash-alert dash-alert--error" style="margin-top:14px">
                        <i class="bi bi-x-circle-fill"></i>
                        <div><strong>Pedido rejeitado.</strong> {{ $application->rejection_reason }}</div>
                    </div>
                @endif

                <a href="{{ route('store-application.status') }}" class="dash-btn dash-btn--outline" style="margin-top:14px">
                    Ver detalhes do pedido
                </a>
            @endif
        </x-dashboard.card>
    </div>

    <x-dashboard.card title="Recomendados para ti" subtitle="Produtos publicados recentemente">
        <x-slot:actions>
            <a href="{{ route('products.index') }}" class="link-btn">Ver catálogo</a>
        </x-slot:actions>

        @if (! empty($recommended))
            <div class="dash-product-grid">
                @foreach ($recommended as $product)
                    <article class="dash-product">
                        <a href="{{ $product['url'] }}" class="dash-product__media">
                            <img src="{{ $product['image'] ? asset($product['image']) : asset('assets/products/img-1.webp') }}"
                                 alt="{{ $product['title'] }}" loading="lazy">
                        </a>
                        <div class="dash-product__body">
                            <a href="{{ $product['url'] }}" class="dash-product__title">{{ $product['title'] }}</a>
                            <strong class="dash-product__price">{{ $fmt($product['price']) }}</strong>
                            @if (! empty($product['city']))
                                <small><i class="bi bi-geo-alt"></i> {{ $product['city'] }}</small>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <span class="empty-state__icon"><i class="bi bi-box-seam"></i></span>
                <h3>Ainda não há produtos</h3>
                <p>Os produtos publicados pelas lojas aprovadas aparecem aqui.</p>
            </div>
        @endif
    </x-dashboard.card>
@endsection
