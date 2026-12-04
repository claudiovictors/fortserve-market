@extends('layouts.dashboard')

@section('title', 'Avaliar produto')

@section('content')
    <x-dashboard.page-head title="Avaliar produto" subtitle="Partilha a tua experiência com outros clientes.">
        <x-slot:actions>
            <a href="{{ route('products.show', $product) }}" class="dash-btn dash-btn--outline">
                <i class="bi bi-arrow-left"></i> Voltar ao produto
            </a>
        </x-slot:actions>
    </x-dashboard.page-head>

    <div class="grid-2--wide grid-2">
        <x-dashboard.card title="A tua avaliação">
            <form method="POST" action="{{ route('reviews.store', $product) }}">
                @csrf

                <fieldset style="border:0;padding:0;margin:0 0 18px">
                    <legend class="form-label">Nota <span>*</span></legend>
                    <div class="dash-star-input">
                        @for ($i = 5; $i >= 1; $i--)
                            <input type="radio" name="rating" id="rating{{ $i }}" value="{{ $i }}" @checked(old('rating') == $i)>
                            <label for="rating{{ $i }}" title="{{ $i }} estrelas"><i class="bi bi-star-fill"></i></label>
                        @endfor
                    </div>
                    @error('rating')<p class="form-error">{{ $message }}</p>@enderror
                </fieldset>

                <div class="form-field">
                    <label class="form-label" for="title">Título <span>(opcional)</span></label>
                    <input class="form-input" id="title" type="text" name="title" maxlength="120" value="{{ old('title') }}" placeholder="Resume a tua opinião numa frase">
                    @error('title')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-field">
                    <label class="form-label" for="comment">Comentário <span>*</span></label>
                    <textarea class="form-textarea" id="comment" name="comment" rows="6" maxlength="2000" required placeholder="O que gostaste ou não gostaste neste produto?">{{ old('comment') }}</textarea>
                    @error('comment')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="dash-btn dash-btn--primary">
                        <i class="bi bi-send"></i> Publicar avaliação
                    </button>
                </div>
            </form>
        </x-dashboard.card>

        <x-dashboard.card title="Produto">
            <div class="cell-title" style="margin-bottom:14px">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="thumb thumb--lg">
                <span>
                    <strong>{{ $product->name }}</strong>
                    <small>{{ $product->store?->name }}</small>
                </span>
            </div>
            <p class="cell-muted">{{ $product->short_description ?? 'Sem descrição curta.' }}</p>
        </x-dashboard.card>
    </div>
@endsection
