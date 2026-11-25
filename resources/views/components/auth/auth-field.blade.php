{{--
    Variáveis: $name, $label, $type, $icon
    Opcionais: $placeholder, $autocomplete, $required (true), $prefix, $hint, $attrs, $value
--}}
@php
    $id = 'f-' . str_replace(['[', ']'], '', $name);
    $isPassword = ($type ?? 'text') === 'password';
@endphp

<div class="field-auth {{ $errors->has($name) ? 'has-error' : '' }}">
    <label for="{{ $id }}">{{ $label }}</label>

    <div class="field-auth__box">
        <i class="bi {{ $icon }}"></i>

        @if (!empty($prefix))
            <span class="field-auth__prefix">{{ $prefix }}</span>
        @endif

        <input id="{{ $id }}"
               name="{{ $name }}"
               type="{{ $type ?? 'text' }}"
               value="{{ $isPassword ? '' : old($name, $value ?? '') }}"
               placeholder="{{ $placeholder ?? '' }}"
               autocomplete="{{ $autocomplete ?? 'off' }}"
               @if ($required ?? true) required @endif
               {!! $attrs ?? '' !!}>

        @if ($isPassword)
            <button type="button" class="field-auth__toggle" data-toggle-password aria-label="Mostrar palavra-passe">
                <i class="bi bi-eye"></i>
            </button>
        @endif
    </div>

    @error($name)
        <p class="field-auth__error" role="alert">{{ $message }}</p>
    @enderror

    @if (!empty($hint))
        <p class="field-auth__hint">{{ $hint }}</p>
    @endif
</div>