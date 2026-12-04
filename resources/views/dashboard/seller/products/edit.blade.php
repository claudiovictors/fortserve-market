@extends('layouts.dashboard')

@section('title', 'Editar produto')

@section('content')
    <x-dashboard.page-head :title="'Editar · ' . $product->name" subtitle="Actualiza a informação, preço, stock e imagens do produto.">
        <x-slot:actions>
            <a href="{{ route('products.show', $product) }}" target="_blank" class="dash-btn dash-btn--outline">
                <i class="bi bi-box-arrow-up-right"></i> Ver produto
            </a>
            <a href="{{ route('seller.products.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    @if ($product->status === \App\Models\Product::STATUS_REJECTED && $product->rejection_reason)
        <div class="dash-alert dash-alert--error">
            <i class="bi bi-x-circle-fill"></i>
            <div>
                <strong>Produto rejeitado.</strong>
                {{ $product->rejection_reason }}
                <br><small>Corrige a informação e guarda para reenviar.</small>
            </div>
        </div>
    @endif

    @include('dashboard.seller.products._form', [
        'action' => route('seller.products.update', $product),
        'method' => 'PATCH',
    ])
@endsection
