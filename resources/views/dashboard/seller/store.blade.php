@extends('layouts.dashboard')

@section('title', 'A minha loja')

@section('content')
    <x-dashboard.page-head title="A minha loja" subtitle="Actualiza a informação pública da tua loja.">
        <x-slot:actions>
            @if ($store->status === \App\Models\Store::STATUS_APPROVED)
                <a href="{{ route('stores.show', $store) }}" target="_blank" class="dash-btn dash-btn--outline">
                    <i class="bi bi-box-arrow-up-right"></i> Ver loja pública
                </a>
            @endif
        </x-slot:actions>
    </x-dashboard.page-head>

    @if ($store->banner_url)
        <div class="store-banner">
            <img src="{{ $store->banner_url }}" alt="{{ $store->name }}">
            <div class="store-banner__overlay">
                <div>
                    <h2>{{ $store->name }}</h2>
                    <p>{{ $store->province }} · {{ $store->municipality }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid-2--wide grid-2">
        <x-dashboard.card title="Informação da loja">
            <form method="POST" action="{{ route('seller.store.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="form-grid">
                    <div class="form-field form-field--full">
                        <label class="form-label" for="name">Nome da loja <span>*</span></label>
                        <input class="form-input" id="name" type="text" name="name" value="{{ old('name', $store->name) }}" required maxlength="120">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field form-field--full">
                        <label class="form-label" for="description">Descrição</label>
                        <textarea class="form-textarea" id="description" name="description" rows="4" maxlength="2000">{{ old('description', $store->description) }}</textarea>
                        @error('description')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="phone">Telefone <span>*</span></label>
                        <input class="form-input" id="phone" type="text" name="phone" value="{{ old('phone', $store->phone) }}" required maxlength="30">
                        @error('phone')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="email">Email comercial <span>*</span></label>
                        <input class="form-input" id="email" type="email" name="email" value="{{ old('email', $store->email) }}" required maxlength="150">
                        @error('email')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="province">Província <span>*</span></label>
                        <input class="form-input" id="province" type="text" name="province" value="{{ old('province', $store->province) }}" required maxlength="80">
                        @error('province')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="municipality">Município <span>*</span></label>
                        <input class="form-input" id="municipality" type="text" name="municipality" value="{{ old('municipality', $store->municipality) }}" required maxlength="80">
                        @error('municipality')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field form-field--full">
                        <label class="form-label" for="address">Endereço <span>*</span></label>
                        <input class="form-input" id="address" type="text" name="address" value="{{ old('address', $store->address) }}" required maxlength="255">
                        @error('address')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="dash-btn dash-btn--primary">
                        <i class="bi bi-check2"></i> Guardar alterações
                    </button>
                </div>
            </form>
        </x-dashboard.card>

        <div class="stack">
            <x-dashboard.card title="Identidade visual" subtitle="Logótipo e banner da loja">
                <div class="store-visual">
                    <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="store-logo">
                    <div>
                        <strong>{{ $store->name }}</strong>
                        <small>Logótipo actual</small>
                    </div>
                </div>

                <form method="POST" action="{{ route('seller.store.update') }}" enctype="multipart/form-data" style="margin-top:14px">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="name" value="{{ $store->name }}">
                    <input type="hidden" name="description" value="{{ $store->description }}">
                    <input type="hidden" name="phone" value="{{ $store->phone }}">
                    <input type="hidden" name="email" value="{{ $store->email }}">
                    <input type="hidden" name="province" value="{{ $store->province }}">
                    <input type="hidden" name="municipality" value="{{ $store->municipality }}">
                    <input type="hidden" name="address" value="{{ $store->address }}">

                    <div class="upload-grid">
                        <div class="form-field">
                            <label class="form-label" for="logo">Logótipo</label>
                            <label class="upload" for="logo">
                                <span class="upload__icon"><i class="bi bi-image"></i></span>
                                <strong>Carregar logótipo</strong>
                                <small>JPG, PNG ou WebP · máx. 3 MB</small>
                                <input id="logo" type="file" name="logo" accept="image/jpeg,image/png,image/webp">
                            </label>
                            @error('logo')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label" for="banner">Banner</label>
                            <label class="upload" for="banner">
                                <span class="upload__icon"><i class="bi bi-card-image"></i></span>
                                <strong>Carregar banner</strong>
                                <small>JPG, PNG ou WebP · máx. 5 MB</small>
                                <input id="banner" type="file" name="banner" accept="image/jpeg,image/png,image/webp">
                            </label>
                            @error('banner')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="dash-btn dash-btn--outline">Actualizar imagens</button>
                    </div>
                </form>
            </x-dashboard.card>

            <x-dashboard.card title="Estado da loja">
                <dl class="detail-list">
                    <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$store->status" /></dd></div>
                    <div><dt>Categoria</dt><dd>{{ $store->category?->name ?? '—' }}</dd></div>
                    <div><dt>Aprovada em</dt><dd>{{ $store->approved_at?->format('d/m/Y') ?? '—' }}</dd></div>
                    <div><dt>Loja oficial</dt><dd>{{ $store->is_official ? 'Sim' : 'Não' }}</dd></div>
                </dl>

                <p class="cell-muted" style="margin-top:12px">
                    Para alterar a categoria ou o nome legal da loja, contacta o suporte.
                </p>
            </x-dashboard.card>
        </div>
    </div>
@endsection
