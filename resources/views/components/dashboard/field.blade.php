@props(['label' => null])
<div {{ $attributes->merge(['class' => 'form-field']) }}>
    @if ($label)
        <label class="form-label">{{ $label }}</label>
    @endif
    {{ $slot }}
</div>
