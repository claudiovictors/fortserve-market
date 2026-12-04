@php
    use App\Support\SellerCta;

    $sellerCta = SellerCta::for(auth()->user());

    $marketplaceLinks = [
        ['label' => 'Início',                'url' => route('home.index')],
        ['label' => 'Explorar produtos',     'url' => route('products.index')],
        ['label' => 'Categorias',            'url' => route('home.index') . '#categorias'],
        ['label' => 'Produtos em destaque',  'url' => route('home.index') . '#destaques'],
    ];

    $sellerLinks = [
        ['label' => 'Abrir uma loja',        'url' => $sellerCta['url']],
        ['label' => 'Como funciona',         'url' => route('home.index') . '#como-funciona'],
        auth()->check()
            ? ['label' => 'A minha conta',   'url' => route('dashboard')]
            : ['label' => 'Entrar',          'url' => route('login')],
    ];

    $helpLinks = [
        ['label' => 'Contacto',                 'url' => route('pages.contact')],
        ['label' => 'Termos e condições',       'url' => route('pages.terms')],
        ['label' => 'Política de privacidade',  'url' => route('pages.privacy')],
    ];
@endphp

<footer class="footer">
    <div class="container footer__grid footer__grid--four">

        {{-- Marca --}}
        <section class="footer__col footer__brand">
            <a href="{{ route('home.index') }}" class="footer__logo" aria-label="Página inicial">
                <img src="{{ asset('assets/images/logo-white.png') }}" alt="Fortserve Market" height="44">
            </a>
            <p class="footer__about">
                Um marketplace para descobrir produtos, comprar com confiança e dar visibilidade
                a negócios de diferentes setores.
            </p>
        </section>

        {{-- Marketplace --}}
        <nav class="footer__col" aria-label="Marketplace">
            <h3 class="footer__title">Marketplace</h3>
            <ul class="footer__list">
                @foreach ($marketplaceLinks as $item)
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        {{-- Vendedores --}}
        <nav class="footer__col" aria-label="Para vendedores">
            <h3 class="footer__title">Para vendedores</h3>
            <ul class="footer__list">
                @foreach ($sellerLinks as $item)
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        {{-- Ajuda --}}
        <nav class="footer__col" aria-label="Ajuda">
            <h3 class="footer__title">Ajuda</h3>
            <ul class="footer__list">
                @foreach ($helpLinks as $item)
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>
    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>&copy; {{ date('Y') }} Fortserve Market. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>
