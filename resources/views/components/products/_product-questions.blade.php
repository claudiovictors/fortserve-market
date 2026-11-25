<section class="panel qa" id="perguntas">
    <h2 class="block-title">Perguntas e respostas</h2>

    <form class="ask" method="POST" action="#" data-ask-form>
        @csrf
        <input type="text" name="question" maxlength="200" placeholder="Faz uma pergunta ao vendedor…" aria-label="A tua pergunta">
        <button type="submit" class="btn btn--solid">Perguntar</button>
    </form>

    <ul class="qa-list" data-qa-list>
        @foreach ($product['questions'] as $qa)
            <li class="qa-item">
                <p class="qa-item__q"><i class="bi bi-chat-left-text"></i>{{ $qa['q'] }}</p>
                <p class="qa-item__a">
                    <i class="bi bi-arrow-return-right"></i>
                    <span>{{ $qa['a'] }} <small>— {{ $product['seller']['name'] }}, {{ $qa['date'] }}</small></span>
                </p>
            </li>
        @endforeach
    </ul>
</section>