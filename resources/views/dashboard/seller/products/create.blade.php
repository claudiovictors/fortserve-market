@extends('layouts.dashboard')

@section('title', 'Adicionar produto')

@section('content')
    <x-dashboard.page-head title="Adicionar produto" subtitle="Cria um novo produto para a tua loja. Será revisto antes de ser publicado.">
        <x-slot:actions>
            <a href="{{ route('seller.products.index') }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    @include('dashboard.seller.products._form', [
        'action' => route('seller.products.store'),
        'method' => null,
    ])
@endsection
