@props([
    'size' => null,
    'id' => null, 'name' => null, 'label' => null, 'helper' => null,
    'min' => 0, 'max' => 100, 'step' => 1, 'value' => 50,
    'showValues' => false, 'disabled' => false, 'error' => null, 'rows' => null,
])

@aware(['size' => 'md'])

@php
    $sizes = ['sm' => 'h-1 [&::-webkit-slider-thumb]:size-3 [&::-moz-range-thumb]:size-3', 'md' => 'h-2 [&::-webkit-slider-thumb]:size-4 [&::-moz-range-thumb]:size-4', 'lg' => 'h-3 [&::-webkit-slider-thumb]:size-5 [&::-moz-range-thumb]:size-5'];
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($label)<label @if($fieldId) for="{{ $fieldId }}" @endif class="mb-2 block text-sm font-medium text-base-content">{{ $label }}</label>@endif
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
        {{ $attributes->class(($sizes[$size] ?? $sizes['md']).' w-full cursor-pointer appearance-none [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-primary [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-0 [&::-moz-range-thumb]:bg-primary focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded-full bg-base-400 accent-primary disabled:pointer-events-none disabled:opacity-50') }}
    >
    @if ($showValues)
        <div class="mt-2 flex justify-between text-xs text-base-content/60"><span>{{ $min }}</span><span>{{ $max }}</span></div>
    @endif
    @if ($helper)<p class="mt-2 text-sm text-base-content/60">{{ $helper }}</p>@endif
    <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-error', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
</div>
