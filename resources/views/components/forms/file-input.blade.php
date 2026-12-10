@props([
    'id' => null, 'name' => null, 'label' => null, 'helper' => null, 'error' => null,
    'size' => null, 'rows' => null, 'button' => false, 'disabled' => false, 'required' => false, 'multiple' => false,
])

@aware(['size' => 'md'])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($label)<label @if($fieldId) for="{{ $fieldId }}" @endif class="mb-2 block text-sm font-medium text-base-content">{{ $label }}</label>@endif
    <input
        @if($fieldId) id="{{ $fieldId }}" @endif
        @if($name) name="{{ $name }}" @endif
        type="file"
        @if($disabled) disabled @endif
        @if($required) required @endif
        @if($multiple) multiple @endif
        @if($errorMessage) aria-invalid="true" @endif
        data-form-control
        {{ $attributes->class([
            'block w-full border border-base-300 text-base-content disabled:pointer-events-none disabled:opacity-50 file:me-4 file:border-0 file:bg-base-200 file:font-medium file:text-base-content hover:file:bg-base-200',
            \App\Support\FormControlSize::fileClasses($size),
            $button ? 'border-0 file:rounded-lg file:bg-primary file:text-primary-content hover:file:bg-primary' : 'rounded-lg',
            'border-error' => $errorMessage,
        ]) }}
    >
    <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-error', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
    @if ($helper && ! $errorMessage)
        <p class="mt-2 text-sm text-base-content/60">{{ $helper }}</p>
    @endif
</div>
