@extends('layouts.main')

@section('title', 'Termos e condições')

@section('content')
    <main class="legal container">
        <nav class="legal__back" aria-label="Voltar">
            <a href="{{ route('home.index') }}"><i class="bi bi-arrow-left"></i> Voltar ao início</a>
        </nav>

        <header class="legal__head">
            <span class="l-eyebrow">Informação legal</span>
            <h1>Termos e condições</h1>
            <p>Condições gerais de utilização do Fortserve Market.</p>
        </header>

        <div class="legal__content">
            <section>
                <h2>1. Utilização da plataforma</h2>
                <p>
                    O Fortserve Market disponibiliza um espaço digital onde compradores podem
                    consultar produtos e vendedores podem apresentar os seus catálogos. A utilização
                    da plataforma implica o cumprimento destes termos e da legislação aplicável.
                </p>
            </section>

            <section>
                <h2>2. Conta de utilizador</h2>
                <p>
                    Cada utilizador é responsável pela veracidade dos dados que fornece e pela
                    segurança das suas credenciais de acesso. A conta é pessoal e não deve ser
                    partilhada com terceiros.
                </p>
            </section>

            <section>
                <h2>3. Produtos e lojas</h2>
                <p>
                    A informação sobre produtos, preços, disponibilidade e condições de venda é
                    da responsabilidade de cada loja. O Fortserve Market apresenta essa informação
                    no estado em que é publicada pelos vendedores.
                </p>
            </section>

            <section>
                <h2>4. Encomendas e pagamentos</h2>
                <p>
                    As condições aplicáveis a cada encomenda são apresentadas durante o processo de
                    compra. O utilizador deve confirmar os dados da encomenda antes de a concluir.
                </p>
            </section>

            <section>
                <h2>5. Alterações</h2>
                <p>
                    Estes termos podem ser atualizados para refletir alterações na plataforma ou na
                    legislação aplicável. A versão em vigor é a que se encontra publicada nesta página.
                </p>
            </section>
        </div>
    </main>
@endsection
