@props([
    'id' => null, 'name' => null, 'label' => null, 'helper' => null,
    'min' => 0, 'max' => 100, 'step' => 1, 'value' => 50,
    'showValues' => false, 'disabled' => false, 'error' => null, 'rows' => null,
])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($label)<label @if($fieldId) for="{{ $fieldId }}" @endif class="mb-2 block text-sm font-medium text-foreground">{{ $label }}</label>@endif
    <input
        @if($fieldId) id="{{ $fieldId }}" @endif
        @if($name) name="{{ $name }}" @endif
        type="range"
        min="{{ $min }}"
        max="{{ $max }}"
        step="{{ $step }}"
        value="{{ $value }}"
        @if($disabled) disabled @endif
        data-form-control
        {{ $attributes->class('h-2 w-full cursor-pointer appearance-none rounded-full bg-surface-2 accent-primary disabled:pointer-events-none disabled:opacity-50') }}
    >
    @if ($showValues)
        <div class="mt-2 flex justify-between text-xs text-muted-foreground-1"><span>{{ $min }}</span><span>{{ $max }}</span></div>
    @endif
    @if ($helper)<p class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>@endif
    <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-destructive', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
</div>
