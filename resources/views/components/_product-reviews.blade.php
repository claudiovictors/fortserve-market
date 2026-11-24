<section class="panel reviews" id="avaliacoes">
    <h2 class="block-title">Avaliações dos clientes</h2>

    <div class="reviews__summary">
        <div class="score">
            <strong>{{ number_format($average, 1, ',', '') }}</strong>
            {{ $stars($average, 'stars--lg') }}
            <span>{{ $total }} avaliações</span>
        </div>

        <div class="dist" role="group" aria-label="Filtrar por estrelas">
            @foreach ([5, 4, 3, 2, 1] as $s)
                @php
                    $count = $product['distribution'][$s] ?? 0;
                    $pct   = $total ? round($count / $total * 100) : 0;
                @endphp
                <button type="button" class="dist__row" data-filter="{{ $s }}" aria-pressed="false">
                    <span class="dist__label">{{ $s }} <i class="bi bi-star-fill"></i></span>
                    <span class="dist__bar"><span style="width: {{ $pct }}%"></span></span>
                    <span class="dist__count">{{ $count }}</span>
                </button>
            @endforeach
            <button type="button" class="dist__clear" data-filter="all" hidden>
                <i class="bi bi-x-lg"></i> Limpar filtro
            </button>
        </div>

        <div class="reviews__cta">
            <p>Já comprou este produto?</p>
            <a href="#escrever" class="btn btn--outline" data-open-review>Escrever avaliação</a>
        </div>
    </div>

    <div class="reviews__toolbar">
        <p data-review-count>{{ count($product['reviews']) }} avaliações</p>
        <label class="select">
            <span>Ordenar por</span>
            <select data-review-sort>
                <option value="recent">Mais recentes</option>
                <option value="helpful">Mais úteis</option>
                <option value="high">Melhor nota</option>
                <option value="low">Pior nota</option>
            </select>
        </label>
    </div>

    <ul class="review-list" data-review-list>
        @foreach ($product['reviews'] as $r)
            <li class="review"
                data-rating="{{ $r['rating'] }}"
                data-date="{{ $r['date'] }}"
                data-helpful="{{ $r['helpful'] }}">
                <span class="review__avatar">{{ mb_strtoupper(mb_substr($r['author'], 0, 1)) }}</span>

                <div class="review__body">
                    <header class="review__head">
                        <strong>{{ $r['author'] }}</strong>
                        @if ($r['verified'])
                            <span class="verified"><i class="bi bi-patch-check-fill"></i> Compra verificada</span>
                        @endif
                        <time datetime="{{ $r['date'] }}">
                            {{ \Carbon\Carbon::parse($r['date'])->locale('pt_PT')->translatedFormat('d M Y') }}
                        </time>
                    </header>

                    {{ $stars($r['rating']) }}
                    <h3 class="review__title">{{ $r['title'] }}</h3>
                    <p class="review__text">{{ $r['text'] }}</p>

                    @if (!empty($r['reply']))
                        <div class="review__reply">
                            <strong><i class="bi bi-arrow-return-right"></i> Resposta do vendedor</strong>
                            <p>{{ $r['reply'] }}</p>
                        </div>
                    @endif

                    <button type="button" class="helpful" aria-pressed="false">
                        <i class="bi bi-hand-thumbs-up"></i> Útil (<span>{{ $r['helpful'] }}</span>)
                    </button>
                </div>
            </li>
        @endforeach
    </ul>

    <p class="reviews__empty" data-review-empty hidden>Ainda não há avaliações com esta nota.</p>

    {{-- Enquanto action="#", o JS da página simula a publicação. Com uma action real, o formulário é enviado normalmente. --}}
    <form class="review-form" id="escrever" method="POST" action="#" data-review-form novalidate>
        @csrf
        <h3>Escrever avaliação</h3>

        <fieldset class="star-input">
            <legend>A tua nota</legend>
            @for ($i = 5; $i >= 1; $i--)
                <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}">
                <label for="star{{ $i }}" title="{{ $i }} estrelas"><i class="bi bi-star-fill"></i></label>
            @endfor
        </fieldset>

        <label class="field">
            <span>Título</span>
            <input type="text" name="title" maxlength="80" placeholder="Resume numa frase">
        </label>

        <label class="field">
            <span>Comentário</span>
            <textarea name="comment" rows="4" maxlength="800" placeholder="O que gostaste ou não gostaste neste produto?"></textarea>
        </label>

        <p class="form-msg" data-form-msg role="alert"></p>
        <button type="submit" class="btn btn--solid">Publicar avaliação</button>
    </form>
</section>