@php
    $editing = isset($product) && $product;
    $value = fn (string $field, $default = null) => old($field, $editing ? $product->{$field} : $default);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if (! empty($method))
        @method($method)
    @endif

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Informação básica">
                <div class="form-grid">
                    <div class="form-field form-field--full">
                        <label class="form-label" for="name">Nome do produto <span>*</span></label>
                        <input class="form-input" id="name" type="text" name="name" value="{{ $value('name') }}" required maxlength="180">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="category_id">Categoria <span>*</span></label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Seleciona uma categoria</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $value('category_id') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="sku">Referência / SKU</label>
                        <input class="form-input" id="sku" type="text" name="sku" value="{{ $value('sku') }}" maxlength="60">
                        @error('sku')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field form-field--full">
                        <label class="form-label" for="short_description">Descrição curta</label>
                        <textarea class="form-textarea" id="short_description" name="short_description" rows="2" maxlength="500" placeholder="Resumo que aparece nos cartões do catálogo.">{{ $value('short_description') }}</textarea>
                        @error('short_description')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field form-field--full">
                        <label class="form-label" for="description">Descrição completa <span>*</span></label>
                        <textarea class="form-textarea" id="description" name="description" rows="7" required minlength="20" placeholder="Descreve as características, materiais, garantia e condições de entrega.">{{ $value('description') }}</textarea>
                        <p class="form-hint">Mínimo de 20 caracteres. Esta descrição aparece na página do produto.</p>
                        @error('description')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </x-dashboard.card>

            <x-dashboard.card title="Preço e stock">
                <div class="form-grid form-grid--3">
                    <div class="form-field">
                        <label class="form-label" for="price">Preço (Kz) <span>*</span></label>
                        <input class="form-input" id="price" type="number" name="price" value="{{ $value('price') }}" required min="0" step="0.01">
                        @error('price')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="compare_price">Preço antigo (Kz)</label>
                        <input class="form-input" id="compare_price" type="number" name="compare_price" value="{{ $value('compare_price') }}" min="0" step="0.01">
                        <p class="form-hint">Opcional. Deve ser superior ao preço actual.</p>
                        @error('compare_price')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="stock">Stock <span>*</span></label>
                        <input class="form-input" id="stock" type="number" name="stock" value="{{ $value('stock', 0) }}" required min="0" max="1000000">
                        @error('stock')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="low_stock_threshold">Alerta de stock baixo</label>
                        <input class="form-input" id="low_stock_threshold" type="number" name="low_stock_threshold" value="{{ $value('low_stock_threshold', 5) }}" min="0" max="10000">
                        @error('low_stock_threshold')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </x-dashboard.card>
        </div>

        <div class="stack">
            <x-dashboard.card title="Imagens" subtitle="Até 6 imagens · JPG, PNG ou WebP · máx. 4 MB cada">
                <label class="upload" for="images">
                    <span class="upload__icon"><i class="bi bi-cloud-arrow-up"></i></span>
                    <strong>Carregar imagens</strong>
                    <small>A primeira imagem será a principal.</small>
                    <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
                </label>
                @error('images')<p class="form-error">{{ $message }}</p>@enderror
                @error('images.*')<p class="form-error">{{ $message }}</p>@enderror

                @if ($editing && $product->images->isNotEmpty())
                    <div class="image-grid" style="margin-top:14px">
                        @foreach ($product->images as $image)
                            <figure class="image-grid__item">
                                <img src="{{ asset($image->path) }}" alt="{{ $product->name }}">
                                @if ($image->is_primary)
                                    <figcaption>Principal</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>

                    <p class="form-hint" style="margin-top:10px">
                        Para remover uma imagem, usa a opção "Eliminar imagem" na lista abaixo.
                    </p>

                    <div class="stack" style="gap:6px;margin-top:8px">
                        @foreach ($product->images as $image)
                            <div class="image-row">
                                <span>{{ $image->is_primary ? 'Imagem principal' : 'Imagem adicional' }}</span>
                                <form method="POST" action="{{ route('seller.products.images.destroy', [$product, $image]) }}"
                                      onsubmit="return confirm('Eliminar esta imagem?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-btn link-btn--danger">Eliminar imagem</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-dashboard.card>

            <x-dashboard.card title="Publicação">
                <p class="cell-muted">
                    Os produtos novos e os rejeitados que reenvias passam por revisão antes de ficarem visíveis. As alterações a produtos já publicados ficam disponíveis imediatamente.
                </p>

                @if ($editing)
                    <dl class="detail-list" style="margin-top:12px">
                        <div><dt>Estado</dt><dd><x-dashboard.status-badge :status="$product->status" /></dd></div>
                        <div><dt>Criado em</dt><dd>{{ $product->created_at->format('d/m/Y') }}</dd></div>
                        <div><dt>Actualizado em</dt><dd>{{ $product->updated_at->format('d/m/Y H:i') }}</dd></div>
                    </dl>
                @endif

                <div class="form-actions">
                    <button type="submit" class="dash-btn dash-btn--primary dash-btn--block">
                        <i class="bi bi-send"></i> {{ $editing ? 'Guardar e reenviar' : 'Submeter produto' }}
                    </button>
                </div>

                <a href="{{ route('seller.products.index') }}" class="dash-btn dash-btn--ghost dash-btn--block" style="margin-top:8px">
                    Cancelar
                </a>
            </x-dashboard.card>
        </div>
    </div>
</form>
