@props([
    'id' => null, 'name' => null, 'label' => null, 'labelHidden' => false,
    'helper' => null, 'hint' => null, 'error' => null, 'value' => null,
    'placeholder' => 'Escribe aquí...', 'size' => 'md', 'rows' => null,
    'disabled' => false, 'readonly' => false, 'required' => false,
])

@php
    $fieldId = $id ?? 'text-editor-'.\Illuminate\Support\Str::uuid();
    $errorKey = $name ? str_replace(['[', ']'], ['.', ''], $name) : null;
    $errorMessage = $error ?? ($errorKey && isset($errors) ? $errors->first($errorKey) : null);
    $initialValue = $errorKey ? old($errorKey, $value ?? (string) $slot) : ($value ?? (string) $slot);
    $sizes = ['sm' => 'px-3 py-2 text-sm', 'md' => 'px-4 py-3 text-sm', 'lg' => 'p-4 text-base'];
    $describedBy = trim(($helper ? $fieldId.'-help ' : '').$fieldId.'-error');
@endphp

<div data-text-editor @if ($name) data-form-field="{{ $name }}" @endif @class(['w-full', \App\Support\TailwindRows::classes($rows)])>
    @if ($label)
        <div class="mb-2 flex items-center justify-between gap-3">
            <label id="{{ $fieldId }}-label" for="{{ $fieldId }}" class="{{ $labelHidden ? 'sr-only' : 'block text-sm font-medium text-foreground' }}">{{ $label }}</label>
            @if ($hint && ! $labelHidden)
                <span class="text-sm text-muted-foreground-1">{{ $hint }}</span>
            @endif
        </div>
    @endif

    <div
        data-text-editor-shell
        data-form-control
        tabindex="-1"
        @if ($errorMessage) aria-invalid="true" @endif
        {{ $attributes->only('class')->class([
            'relative overflow-hidden rounded-lg border border-layer-line bg-layer text-foreground focus-within:border-primary-focus focus-within:ring-1 focus-within:ring-primary-focus',
            'opacity-50' => $disabled,
        ]) }}>
        <div data-text-editor-toolbar hidden class="flex gap-2 border-b border-layer-line p-2" role="group" aria-label="Formato del texto">
            <button type="button" data-text-editor-action="bold" aria-pressed="false" @disabled($disabled || $readonly) class="rounded px-3 py-1 text-sm font-bold hover:bg-surface aria-pressed:bg-primary/10 aria-pressed:text-primary disabled:pointer-events-none disabled:opacity-50">Negrita</button>
            <button type="button" data-text-editor-action="italic" aria-pressed="false" @disabled($disabled || $readonly) class="rounded px-3 py-1 text-sm italic hover:bg-surface aria-pressed:bg-primary/10 aria-pressed:text-primary disabled:pointer-events-none disabled:opacity-50">Cursiva</button>
        </div>

        <textarea
            id="{{ $fieldId }}"
            @if ($name) name="{{ $name }}" @endif
            data-text-editor-input
            @if ($label) aria-labelledby="{{ $fieldId }}-label" @endif
            aria-describedby="{{ $describedBy }}"
            @if ($errorMessage) aria-invalid="true" @endif
            placeholder="{{ $placeholder }}"
            @disabled($disabled)
            @readonly($readonly)
            @required($required)
            {{ $attributes->except('class')->class(['block min-h-40 w-full border-0 bg-transparent focus:ring-0', $sizes[$size] ?? $sizes['md']]) }}
        >{{ $initialValue }}</textarea>

        <div data-text-editor-field hidden data-editor-class="{{ $sizes[$size] ?? $sizes['md'] }}"></div>
    </div>

    <p data-form-error id="{{ $fieldId }}-error" role="alert" aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-destructive', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
    @if ($helper)
        <p id="{{ $fieldId }}-help" class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
    @endif
</div>
