@props([
    'id' => null, 'name' => null, 'label' => null, 'labelHidden' => false,
    'helper' => null, 'hint' => null, 'error' => null, 'value' => null,
    'variant' => 'default', 'size' => 'md', 'rows' => null, 'textareaRows' => 3,
    'autoResize' => false, 'disabled' => false, 'readonly' => false, 'required' => false,
])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $sizes = ['sm' => 'py-2 px-3 text-sm', 'md' => 'py-2.5 sm:py-3 px-4 sm:text-sm', 'lg' => 'p-4 sm:text-base'];
    $variants = [
        'default' => 'bg-layer border-layer-line focus:border-primary-focus focus:ring-primary-focus',
        'filled' => 'bg-surface border-transparent focus:bg-layer focus:border-primary-focus focus:ring-primary-focus',
        'underline' => 'px-0 bg-transparent border-t-transparent border-x-transparent border-b-2 border-b-line-2 rounded-none focus:border-t-transparent focus:border-x-transparent focus:border-b-primary-focus focus:ring-0',
    ];
    $isFloating = $variant === 'floating';
    $layoutRows = is_numeric($rows) ? null : $rows;
    $nativeRows = is_numeric($rows) ? (int) $rows : (int) $textareaRows;
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($layoutRows)]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($label && ! $isFloating)
        <div class="mb-2 flex items-center justify-between gap-3">
            <label @if($fieldId) for="{{ $fieldId }}" @endif class="{{ $labelHidden ? 'sr-only' : 'block text-sm font-medium text-foreground' }}">{{ $label }}</label>
            @if ($hint && ! $labelHidden)<span class="text-sm text-muted-foreground-1">{{ $hint }}</span>@endif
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
                'peer block w-full rounded-lg border text-foreground placeholder:text-muted-foreground-1 disabled:pointer-events-none disabled:opacity-50',
                $sizes[$size] ?? $sizes['md'],
                $variants[$variant] ?? $variants['default'],
                'border-destructive focus:border-destructive focus:ring-destructive' => $errorMessage,
                'pt-6 pb-2' => $isFloating,
                'overflow-hidden resize-none' => $autoResize,
            ]) }}
        >{{ $value ?? $slot }}</textarea>

        @if ($label && $isFloating)
            <label @if($fieldId) for="{{ $fieldId }}" @endif class="pointer-events-none absolute start-0 top-0 h-full origin-[0_0] truncate border border-transparent p-3 text-muted-foreground-1 transition duration-100 ease-in-out peer-placeholder-shown:translate-y-1.5 peer-placeholder-shown:scale-100 peer-focus:translate-y-0 peer-focus:scale-90 peer-disabled:opacity-50 scale-90">{{ $label }}</label>
        @endif
    </div>

    <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-destructive', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
    @if ($helper && ! $errorMessage)
        <p class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
    @endif
</div>
