@extends('layouts.main')

@section('title', 'Política de privacidade')

@section('content')
    <main class="legal container">
        <nav class="legal__back" aria-label="Voltar">
            <a href="{{ route('home.index') }}"><i class="bi bi-arrow-left"></i> Voltar ao início</a>
        </nav>

        <header class="legal__head">
            <span class="l-eyebrow">Informação legal</span>
            <h1>Política de privacidade</h1>
            <p>Como os dados dos utilizadores são tratados no Fortserve Market.</p>
        </header>

        <div class="legal__content">
            <section>
                <h2>1. Dados recolhidos</h2>
                <p>
                    A plataforma pode recolher os dados necessários para criar e gerir a conta,
                    processar encomendas e permitir a comunicação entre compradores e vendedores.
                </p>
            </section>

            <section>
                <h2>2. Finalidade do tratamento</h2>
                <p>
                    Os dados são utilizados para prestar os serviços da plataforma, gerir a conta,
                    acompanhar encomendas, responder a pedidos de apoio e melhorar a experiência de
                    utilização.
                </p>
            </section>

            <section>
                <h2>3. Partilha de informação</h2>
                <p>
                    A informação necessária para a concretização de uma encomenda pode ser partilhada
                    com a loja responsável pela venda. Os dados não são utilizados para finalidades
                    diferentes das que justificam a sua recolha.
                </p>
            </section>

            <section>
                <h2>4. Segurança</h2>
                <p>
                    São aplicadas medidas técnicas e organizativas para proteger os dados contra
                    acesso não autorizado, perda ou alteração.
                </p>
            </section>

            <section>
                <h2>5. Direitos do utilizador</h2>
                <p>
                    O utilizador pode consultar e atualizar os seus dados na área de perfil. Para
                    questões adicionais sobre privacidade, utiliza a página de contacto.
                </p>
                <a href="{{ route('pages.contact') }}" class="btn btn--outline">Ir para contacto</a>
            </section>
        </div>
    </main>
@endsection
