@php
    // Número em formato internacional, sem "+" nem espaços (ex.: 244923000000)
    $whatsapp = [
        'number'  => '244923000000',
        'message' => 'Olá! Preciso de ajuda com a minha compra.',
    ];
    $faq = [
        ['label' => 'Assistência Técnica',    'url' => '#'],
        ['label' => 'FAQ',                    'url' => '#'],
        ['label' => 'Fala Connosco',          'url' => '#'],
        ['label' => 'Pós-venda',              'url' => '#'],
        ['label' => 'Termos e Condições',     'url' => '#'],
        ['label' => 'Formas de Pagamento',    'url' => '#'],
        ['label' => 'Política de Privacidade','url' => '#'],
        ['label' => 'Política de Troca',      'url' => '#'],
        ['label' => 'Política de Cookies',    'url' => '#'],
    ];

    $institutional = [
        ['label' => 'Quem Somos', 'url' => '#'],
        ['label' => 'Lojas',      'url' => '#'],
    ];

    $socials = [
        ['label' => 'Facebook',  'icon' => 'bi-facebook',  'url' => '#'],
        ['label' => 'Instagram', 'icon' => 'bi-instagram', 'url' => '#'],
        ['label' => 'YouTube',   'icon' => 'bi-youtube',   'url' => '#'],
        ['label' => 'LinkedIn',  'icon' => 'bi-linkedin',  'url' => '#'],
    ];
@endphp

<footer class="footer">
    <div class="container footer__grid">

        {{-- Marca + selos --}}
        <section class="footer__col footer__brand">
            <a href="/" class="footer__logo" aria-label="Página inicial">
                <img src="{{ asset('images/logo-white.svg') }}" alt="Logo" height="44">
            </a>
            <p class="footer__about">
                Alimentação, construção, informática e muito mais, num só lugar e com entrega em casa ou na obra.
            </p>

            <h3 class="footer__title">Site Seguro</h3>
            <ul class="footer__seals">
                <li><i class="bi bi-shield-lock"></i><span>Pagamento protegido</span></li>
                <li><i class="bi bi-patch-check"></i><span>Empresa certificada</span></li>
            </ul>
        </section>

        {{-- Dúvidas --}}
        <nav class="footer__col" aria-label="Dúvidas">
            <h3 class="footer__title">Dúvidas</h3>
            <ul class="footer__list">
                @foreach ($faq as $item)
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        {{-- Institucional --}}
        <nav class="footer__col" aria-label="Institucional">
            <h3 class="footer__title">Institucional</h3>
            <ul class="footer__list">
                @foreach ($institutional as $item)
                    <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        {{-- Suporte --}}
        <section class="footer__col">
            <h3 class="footer__title">Suporte</h3>
            <ul class="footer__contact">
                <li><i class="bi bi-clock"></i><span>Segunda a Sexta, das 8h às 17h</span></li>
                <li><i class="bi bi-telephone"></i><a href="tel:+244222000000">222 000 000</a></li>
                <li><i class="bi bi-telephone"></i><a href="tel:+244923000000">923 000 000</a></li>
                <li><i class="bi bi-whatsapp"></i><a href="https://wa.me/{{ $whatsapp['number'] }}" target="_blank" rel="noopener">923 000 000</a></li>
                <li><i class="bi bi-envelope"></i><a href="mailto:cliente@exemplo.ao">cliente@exemplo.ao</a></li>
            </ul>
        </section>

        {{-- Pagamento + redes --}}
        <section class="footer__col">
            <h3 class="footer__title">Formas de Pagamento</h3>
            <ul class="footer__payments">
                <li><i class="bi bi-credit-card-2-front"></i>Multicaixa</li>
                <li><i class="bi bi-phone"></i>Express</li>
                <li><i class="bi bi-bank"></i>Transferência Bancária</li>
            </ul>

            <h3 class="footer__title footer__title--spaced">Redes Sociais</h3>
            <ul class="footer__socials">
                @foreach ($socials as $item)
                    <li>
                        <a href="{{ $item['url'] }}" aria-label="{{ $item['label'] }}" target="_blank" rel="noopener">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>

{{-- Botão flutuante do WhatsApp --}}
<a href="https://wa.me/{{ $whatsapp['number'] }}?text={{ rawurlencode($whatsapp['message']) }}"
   class="whatsapp" target="_blank" rel="noopener" aria-label="Falar connosco no WhatsApp">
    <i class="bi bi-whatsapp"></i>
    <span>Fala connosco</span>
</a>