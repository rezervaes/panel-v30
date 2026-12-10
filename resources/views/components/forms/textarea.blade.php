@props([
    'id' => null, 'name' => null, 'label' => null, 'labelHidden' => false,
    'helper' => null, 'hint' => null, 'error' => null, 'value' => null,
    'variant' => 'default', 'size' => null, 'rows' => null, 'textareaRows' => 3,
    'autoResize' => false, 'disabled' => false, 'readonly' => false, 'required' => false,
])

@aware(['size' => 'md'])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $sizes = \App\Support\FormControlSize::CLASSES;
    $variants = [
        'default' => 'bg-base-100 border-base-300 focus:border-primary focus:ring-primary',
        'filled' => 'bg-base-200 border-transparent focus:bg-base-100 focus:border-primary focus:ring-primary',
        'underline' => 'px-0 bg-transparent border-t-transparent border-x-transparent border-b-2 border-b-base-400 rounded-none focus:border-t-transparent focus:border-x-transparent focus:border-b-primary focus:ring-0',
    ];
    $isFloating = $variant === 'floating';
    $layoutRows = is_numeric($rows) ? null : $rows;
    $nativeRows = is_numeric($rows) ? (int) $rows : (int) $textareaRows;
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($layoutRows)]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($label && ! $isFloating)
        <div class="mb-2 flex items-center justify-between gap-3">
            <label @if($fieldId) for="{{ $fieldId }}" @endif class="{{ $labelHidden ? 'sr-only' : 'block text-sm font-medium text-base-content' }}">{{ $label }}</label>
            @if ($hint && ! $labelHidden)<span class="text-sm text-base-content/60">{{ $hint }}</span>@endif
        </div>
    @endif

    <div @class(['relative' => $isFloating])>
        <textarea
            @if($fieldId) id="{{ $fieldId }}" @endif
            @if($name) name="{{ $name }}" @endif
            rows="{{ $nativeRows }}"
            @if($isFloating) placeholder=" " @endif
            @if($autoResize) data-hs-textarea-auto-height @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            @if($required) required @endif
            @if($errorMessage) aria-invalid="true" @endif
            data-form-control
            {{ $attributes->class([
                'peer block w-full rounded-lg border text-base-content placeholder:text-base-content/60 disabled:pointer-events-none disabled:opacity-50',
                $sizes[$size] ?? $sizes['md'],
                $variants[$variant] ?? $variants['default'],
                'border-error focus:border-error focus:ring-error' => $errorMessage,
                'pt-6 pb-2' => $isFloating,
                'overflow-hidden resize-none' => $autoResize,
            ]) }}
        >{{ $value ?? $slot }}</textarea>

        @if ($label && $isFloating)
            <label @if($fieldId) for="{{ $fieldId }}" @endif class="pointer-events-none absolute start-0 top-0 h-full origin-[0_0] truncate border border-transparent p-3 text-base-content/60 transition duration-100 ease-in-out peer-placeholder-shown:translate-y-1.5 peer-placeholder-shown:scale-100 peer-focus:translate-y-0 peer-focus:scale-90 peer-disabled:opacity-50 scale-90">{{ $label }}</label>
        @endif
    </div>

    <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-error', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
    @if ($helper && ! $errorMessage)
        <p class="mt-2 text-sm text-base-content/60">{{ $helper }}</p>
    @endif
</div>
