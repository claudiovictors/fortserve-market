<section class="panel" id="descricao">
    <h2 class="block-title">Descrição</h2>

    <div class="prose">
        @foreach ($product['description'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>

    <ul class="highlights">
        @foreach ($product['highlights'] as $item)
            <li><i class="bi bi-check2-circle"></i>{{ $item }}</li>
        @endforeach
    </ul>

    <h2 class="block-title block-title--spaced" id="especificacoes">Especificações</h2>
    <dl class="specs">
        @foreach ($product['specs'] as $name => $value)
            <div>
                <dt>{{ $name }}</dt>
                <dd>{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
</section>