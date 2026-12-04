@extends('layouts.main')

@section('title', 'Comprar e vender online')

@section('body-class', 'landing-page')

@section('content')
    <main class="landing">

        {{-- Hero --}}
        <section class="l-hero">
            <div class="container l-hero__inner">
                <div class="l-hero__copy">
                    <span class="l-eyebrow">Marketplace</span>

                    <h1 class="l-hero__title">
                        Descubra, compre e venda.
                        <span>Tudo num só lugar.</span>
                    </h1>

                    <p class="l-hero__text">
                        Produtos de lojas verificadas, num ambiente simples e seguro, para comprar o que
                        precisas ou dar visibilidade ao teu negócio.
                    </p>

                    <div class="l-hero__actions">
                        <a href="{{ route('products.index') }}" class="btn btn--solid">
                            Ver loja <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ $sellerCta['url'] }}" class="btn btn--outline">
                            Abrir uma loja
                        </a>
                    </div>

                    <ul class="l-hero__notes" aria-label="Vantagens da plataforma">
                        <li><i class="bi bi-shield-check"></i> Lojas verificadas</li>
                        <li><i class="bi bi-bag-check"></i> Compra acompanhada</li>
                        <li><i class="bi bi-shop"></i> Venda num só painel</li>
                    </ul>
                </div>

                <div class="l-hero__visual">
                    <div class="l-hero__frame">
                        @if (! empty($heroProduct['image']))
                            <img src="{{ asset($heroProduct['image']) }}" alt="{{ $heroProduct['title'] }}" fetchpriority="high">
                        @else
                            <img src="{{ asset('assets/banners/banner-1.jpeg') }}" alt="Fortserve Market" fetchpriority="high">
                        @endif
                    </div>

                    @if (! empty($heroProduct))
                        <a href="{{ $heroProduct['url'] }}" class="l-hero__product">
                            <span class="l-hero__product-label">Em destaque</span>
                            <strong>{{ \Illuminate\Support\Str::limit($heroProduct['title'], 54) }}</strong>
                            <span class="l-hero__product-price">
                                {{ number_format($heroProduct['price'], 0, ',', '.') }} Kz
                            </span>
                        </a>
                    @endif

                    <span class="l-hero__seal" aria-hidden="true">
                        <i class="bi bi-patch-check"></i>
                    </span>
                </div>
            </div>
        </section>

        {{-- Sobre --}}
        <section id="sobre" class="l-section l-about">
            <div class="container">
                <header class="l-section__head">
                    <span class="l-eyebrow">Sobre o Fortserve Market</span>
                    <h2>Uma plataforma para aproximar quem compra e quem vende.</h2>
                    <p>
                        O Fortserve Market reúne produtos de diferentes lojas num único espaço, com
                        informação clara e caminhos simples para comprar, acompanhar encomendas e gerir
                        um negócio online.
                    </p>
                </header>

                <div class="l-about__grid">
                    <article class="l-about__item">
                        <span class="l-about__icon"><i class="bi bi-grid-1x2"></i></span>
                        <h3>Lojas num só lugar</h3>
                        <p>Encontra alimentação, construção, tecnologia e muito mais sem andar de loja em loja.</p>
                    </article>

                    <article class="l-about__item">
                        <span class="l-about__icon"><i class="bi bi-shield-check"></i></span>
                        <h3>Compra com confiança</h3>
                        <p>Consulta os produtos, as lojas e as avaliações reais antes de decidir.</p>
                    </article>

                    <article class="l-about__item">
                        <span class="l-about__icon"><i class="bi bi-graph-up-arrow"></i></span>
                        <h3>Mais alcance para vender</h3>
                        <p>Cria a tua loja, publica produtos e acompanha as encomendas num painel próprio.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- Categorias --}}
        <section id="categorias" class="l-section l-categories">
            <div class="container">
                <header class="l-section__head l-section__head--row">
                    <div>
                        <span class="l-eyebrow">Explorar</span>
                        <h2>Explore por categorias</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="l-link">
                        Ver todos os produtos <i class="bi bi-arrow-right"></i>
                    </a>
                </header>

                @if ($categories->isNotEmpty())
                    <div class="l-categories__grid">
                        @foreach ($categories as $category)
                            <a href="{{ route('products.index', ['categoria' => $category->slug]) }}" class="l-category">
                                <span class="l-category__icon">
                                    <i class="bi {{ $category->icon ?: 'bi-grid' }}"></i>
                                </span>
                                <span class="l-category__body">
                                    <strong>{{ $category->name }}</strong>
                                    <small>
                                        {{ $category->active_products_count }}
                                        {{ $category->active_products_count === 1 ? 'produto' : 'produtos' }}
                                    </small>
                                </span>
                                <i class="bi bi-arrow-up-right l-category__arrow"></i>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="l-empty">
                        As categorias serão apresentadas assim que estiverem disponíveis.
                    </p>
                @endif
            </div>
        </section>

        {{-- Produtos em destaque --}}
        <section id="destaques" class="l-section l-products">
            <div class="container">
                <header class="l-section__head l-section__head--row">
                    <div>
                        <span class="l-eyebrow">Seleção</span>
                        <h2>Produtos em destaque</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="l-link">
                        Ver catálogo <i class="bi bi-arrow-right"></i>
                    </a>
                </header>

                @if (! empty($featuredProducts))
                    <div class="product-grid l-products__grid">
                        @foreach ($featuredProducts as $product)
                            @include('components.products._product-card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    <div class="l-empty">
                        <p>Ainda não existem produtos publicados.</p>
                        <a href="{{ $sellerCta['url'] }}" class="btn btn--solid">Quero vender</a>
                    </div>
                @endif
            </div>
        </section>

        {{-- Vender --}}
        <section id="vender" class="l-section l-sell">
            <div class="container l-sell__inner">
                <div class="l-sell__copy">
                    <span class="l-eyebrow">Para quem quer vender</span>
                    <h2>Transforma o teu negócio numa loja online.</h2>
                    <p>
                        Abre a tua loja no Fortserve Market, apresenta os teus produtos e acompanha
                        cada encomenda num painel simples e organizado.
                    </p>

                    <ul class="l-check">
                        <li><i class="bi bi-check2"></i> Cria a tua loja e apresenta o teu negócio</li>
                        <li><i class="bi bi-check2"></i> Publica e gere os teus produtos</li>
                        <li><i class="bi bi-check2"></i> Acompanha encomendas e clientes num só painel</li>
                    </ul>

                    <a href="{{ $sellerCta['url'] }}" class="btn btn--solid">
                        {{ $sellerCta['label'] }} <i class="bi bi-arrow-right"></i>
                    </a>

                    <p class="l-sell__hint">{{ $sellerCta['hint'] }}</p>
                </div>

                <div class="l-sell__panel">
                    <ol class="l-sell__steps">
                        <li>
                            <span>1</span>
                            <div>
                                <strong>Candidatura</strong>
                                <p>Apresenta os dados do teu negócio.</p>
                            </div>
                        </li>
                        <li>
                            <span>2</span>
                            <div>
                                <strong>Aprovação</strong>
                                <p>Acompanha o estado da candidatura.</p>
                            </div>
                        </li>
                        <li>
                            <span>3</span>
                            <div>
                                <strong>Loja online</strong>
                                <p>Publica produtos e começa a vender.</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        {{-- Como funciona --}}
        <section id="como-funciona" class="l-section l-how">
            <div class="container">
                <header class="l-section__head">
                    <span class="l-eyebrow">Como funciona</span>
                    <h2>Um caminho claro para comprar e para vender.</h2>
                </header>

                <div class="l-how__tabs" x-data="{ tab: 'comprar' }">
                    <div class="l-how__tablist" role="tablist" aria-label="Como funciona">
                        <button type="button" role="tab" id="tab-comprar"
                                :aria-selected="tab === 'comprar'"
                                :class="{ 'is-active': tab === 'comprar' }"
                                @click="tab = 'comprar'">
                            Para compradores
                        </button>
                        <button type="button" role="tab" id="tab-vender"
                                :aria-selected="tab === 'vender'"
                                :class="{ 'is-active': tab === 'vender' }"
                                @click="tab = 'vender'">
                            Para vendedores
                        </button>
                    </div>

                    <div class="l-how__panel" role="tabpanel" aria-labelledby="tab-comprar"
                         x-show="tab === 'comprar'" x-cloak>
                        <ol class="l-how__list">
                            <li><span>01</span><div><strong>Explora</strong><p>Pesquisa por produto ou navega pelas categorias.</p></div></li>
                            <li><span>02</span><div><strong>Compara</strong><p>Vê preços, promoções, lojas e avaliações reais.</p></div></li>
                            <li><span>03</span><div><strong>Compra</strong><p>Adiciona ao carrinho e conclui a encomenda.</p></div></li>
                            <li><span>04</span><div><strong>Acompanha</strong><p>Consulta o estado das tuas compras na tua conta.</p></div></li>
                        </ol>
                    </div>

                    <div class="l-how__panel" role="tabpanel" aria-labelledby="tab-vender"
                         x-show="tab === 'vender'" x-cloak>
                        <ol class="l-how__list">
                            <li><span>01</span><div><strong>Cria conta</strong><p>Regista-te e inicia sessão na plataforma.</p></div></li>
                            <li><span>02</span><div><strong>Candidata-te</strong><p>Envia os dados do teu negócio para análise.</p></div></li>
                            <li><span>03</span><div><strong>Publica</strong><p>Com a loja aprovada, adiciona os teus produtos.</p></div></li>
                            <li><span>04</span><div><strong>Gere</strong><p>Acompanha encomendas, clientes e avaliações.</p></div></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        {{-- Convite final --}}
        <section class="l-section l-cta">
            <div class="container">
                <div class="l-cta__inner">
                    <div class="l-cta__copy">
                        <h2>Pronto para começar?</h2>
                        <p>Descobre produtos de lojas verificadas ou abre a tua loja no Fortserve Market.</p>
                    </div>

                    <div class="l-cta__actions">
                        <a href="{{ route('products.index') }}" class="btn btn--solid">
                            Ver loja <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="{{ $sellerCta['url'] }}" class="btn btn--outline">
                            Abrir uma loja
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
