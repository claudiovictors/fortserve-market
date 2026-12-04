@extends('layouts.main')

@section('title', 'Contacto')

@section('content')
    <main class="legal container">
        <nav class="legal__back" aria-label="Voltar">
            <a href="{{ route('home.index') }}"><i class="bi bi-arrow-left"></i> Voltar ao início</a>
        </nav>

        <header class="legal__head">
            <span class="l-eyebrow">Ajuda</span>
            <h1>Contacto</h1>
            <p>Encontra o caminho certo para resolver a tua questão.</p>
        </header>

        <div class="legal__grid">
            <section class="legal__block">
                <h2>Questões sobre uma encomenda</h2>
                <p>
                    Abre os detalhes da encomenda na tua conta para consultares o estado da compra
                    e os dados de contacto da loja responsável.
                </p>
                <a href="{{ route('orders.index') }}" class="btn btn--outline">As minhas compras</a>
            </section>

            <section class="legal__block">
                <h2>Questões sobre a tua loja</h2>
                <p>
                    Se já tens uma loja no Fortserve Market, acede ao painel de vendedor para
                    acompanhares produtos, encomendas e avaliações.
                </p>
                <a href="{{ auth()->check() && auth()->user()->hasApprovedStore() ? route('seller.dashboard') : route('store-application.create') }}" class="btn btn--outline">
                    {{ auth()->check() && auth()->user()->hasApprovedStore() ? 'Painel da loja' : 'Abrir uma loja' }}
                </a>
            </section>

            <section class="legal__block">
                <h2>Questões sobre a conta</h2>
                <p>
                    Inicia sessão para atualizares os teus dados, consultares notificações ou
                    acompanhares as tuas compras.
                </p>
                <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="btn btn--outline">
                    {{ auth()->check() ? 'O meu perfil' : 'Entrar' }}
                </a>
            </section>
        </div>
    </main>
@endsection
