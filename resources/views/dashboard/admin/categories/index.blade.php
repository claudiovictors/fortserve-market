@extends('layouts.dashboard')

@section('title', 'Categorias')

@section('content')
    <x-dashboard.page-head title="Categorias" subtitle="Organiza o catálogo por categorias e controla a visibilidade." />

    <div class="grid-2--wide grid-2">
        <div class="stack">
            <x-dashboard.card title="Nova categoria" subtitle="As categorias activas aparecem no catálogo público.">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf

                    <div class="form-grid">
                        <div class="form-field">
                            <label class="form-label" for="name">Nome <span>*</span></label>
                            <input class="form-input" id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="120">
                            @error('name')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label" for="slug">Slug</label>
                            <input class="form-input" id="slug" type="text" name="slug" value="{{ old('slug') }}" maxlength="120" placeholder="Gerado automaticamente">
                            @error('slug')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-field form-field--full">
                            <label class="form-label" for="description">Descrição</label>
                            <textarea class="form-textarea" id="description" name="description" rows="2" maxlength="500">{{ old('description') }}</textarea>
                            @error('description')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label" for="icon">Ícone (Bootstrap Icons)</label>
                            <input class="form-input" id="icon" type="text" name="icon" value="{{ old('icon', 'bi-tag') }}" maxlength="60" placeholder="bi-tag">
                            @error('icon')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-field">
                            <label class="form-label" for="sort_order">Ordem</label>
                            <input class="form-input" id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="9999">
                            @error('sort_order')<p class="form-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="form-field form-field--full">
                            <label class="form-check">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                                <span>Categoria activa</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="dash-btn dash-btn--primary">
                            <i class="bi bi-plus-lg"></i> Criar categoria
                        </button>
                    </div>
                </form>
            </x-dashboard.card>
        </div>

        <div class="stack">
            <x-dashboard.card title="Categorias existentes" :subtitle="$categories->total() . ' categoria(s)'">
                @if ($categories->isEmpty())
                    <div class="empty-state">
                        <span class="empty-state__icon"><i class="bi bi-tags"></i></span>
                        <h3>Ainda não há categorias</h3>
                        <p>Cria a primeira categoria para organizar os produtos.</p>
                    </div>
                @else
                    <div class="category-list">
                        @foreach ($categories as $category)
                            <div class="category-row" x-data="{ edit: false }">
                                <div class="category-row__main">
                                    <span class="category-row__icon"><i class="bi {{ $category->icon ?: 'bi-tag' }}"></i></span>
                                    <div class="category-row__body">
                                        <strong>{{ $category->name }}</strong>
                                        <small>{{ $category->slug }} · {{ $category->products_count }} produto(s) · {{ $category->stores_count }} loja(s)</small>
                                    </div>
                                    <x-dashboard.status-badge :status="$category->is_active ? 'active' : 'inactive'" :label="$category->is_active ? 'Activa' : 'Inactiva'" />
                                    <button type="button" class="dash-btn dash-btn--outline dash-btn--sm" @click="edit = ! edit">Editar</button>
                                </div>

                                <div class="category-row__edit" x-show="edit" x-cloak>
                                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                                        @csrf
                                        @method('PATCH')

                                        <div class="form-grid form-grid--3">
                                            <div class="form-field">
                                                <label class="form-label">Nome</label>
                                                <input class="form-input" type="text" name="name" value="{{ $category->name }}" required maxlength="120">
                                            </div>
                                            <div class="form-field">
                                                <label class="form-label">Slug</label>
                                                <input class="form-input" type="text" name="slug" value="{{ $category->slug }}" maxlength="120">
                                            </div>
                                            <div class="form-field">
                                                <label class="form-label">Ordem</label>
                                                <input class="form-input" type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" max="9999">
                                            </div>
                                            <div class="form-field">
                                                <label class="form-label">Ícone</label>
                                                <input class="form-input" type="text" name="icon" value="{{ $category->icon }}" maxlength="60">
                                            </div>
                                            <div class="form-field form-field--full">
                                                <label class="form-label">Descrição</label>
                                                <textarea class="form-textarea" name="description" rows="2" maxlength="500">{{ $category->description }}</textarea>
                                            </div>
                                            <div class="form-field form-field--full">
                                                <label class="form-check">
                                                    <input type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                                                    <span>Categoria activa</span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="form-actions">
                                            <button type="submit" class="dash-btn dash-btn--primary dash-btn--sm">Guardar</button>
                                            <button type="button" class="dash-btn dash-btn--ghost dash-btn--sm" @click="edit = false">Cancelar</button>
                                        </div>
                                    </form>

                                    @if ($category->products_count === 0 && $category->stores_count === 0)
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                              onsubmit="return confirm('Eliminar esta categoria?')" style="margin-top:8px">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-btn link-btn--danger">Eliminar categoria</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top:16px">
                        <x-dashboard.pagination :paginator="$categories" />
                    </div>
                @endif
            </x-dashboard.card>
        </div>
    </div>
@endsection
