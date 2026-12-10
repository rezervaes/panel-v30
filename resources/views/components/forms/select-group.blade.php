@props([
    'label',
    'disabled' => false,
])

<optgroup label="{{ $label }}" @disabled($disabled)>
    {{ $slot }}
</optgroup>
