@props([
    'id' => null, 'name' => null, 'label' => null, 'helper' => null, 'error' => null,
    'size' => 'md', 'rows' => null, 'button' => false, 'disabled' => false, 'required' => false, 'multiple' => false,
])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $sizes = ['sm' => 'text-xs file:py-2 file:px-3', 'md' => 'text-sm file:py-3 file:px-4', 'lg' => 'text-base file:p-4'];
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($label)<label @if($fieldId) for="{{ $fieldId }}" @endif class="mb-2 block text-sm font-medium text-foreground">{{ $label }}</label>@endif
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
            'block w-full border border-layer-line text-foreground disabled:pointer-events-none disabled:opacity-50 file:me-4 file:border-0 file:bg-surface file:font-medium file:text-foreground hover:file:bg-layer-hover',
            $sizes[$size] ?? $sizes['md'],
            $button ? 'border-0 file:rounded-lg file:bg-primary file:text-primary-foreground hover:file:bg-primary-hover' : 'rounded-lg',
            'border-destructive' => $errorMessage,
        ]) }}
    >
    <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-destructive', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
    @if ($helper && ! $errorMessage)
        <p class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
    @endif
</div>
