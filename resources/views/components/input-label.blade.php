@props(['value'])

<label {{ $attributes->merge(['class' => 'form-label visually-hidden']) }}>
    {{ $value ?? $slot }}
</label>