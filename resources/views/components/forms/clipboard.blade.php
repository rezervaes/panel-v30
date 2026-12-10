@props([
    'id' => null,
    'name' => null,
    'value' => '',
    'label' => null,
    'helper' => null,
    'size' => null,
    'rows' => null,
    'readonly' => true,
    'disabled' => false,
    'copyText' => 'Copiar',
    'successText' => 'Copiado',
])

@aware(['size' => 'md'])

@php
    $fieldId = $id ?? 'clipboard-' . \Illuminate\Support\Str::uuid();
    $sizes = \App\Support\FormControlSize::CLASSES;
    $sizeClasses = $sizes[$size] ?? $sizes['md'];
@endphp

<div @class(['w-full min-w-0', \App\Support\TailwindRows::classes($rows)])>
    @if ($label)
        <label for="{{ $fieldId }}" class="mb-2 block text-sm font-medium text-base-content">{{ $label }}</label>
    @endif

    <div class="flex min-w-0 rounded-lg shadow-2xs">
        <input
            id="{{ $fieldId }}"
            @if ($name) name="{{ $name }}" @endif
            type="text"
            value="{{ $value }}"
            @readonly($readonly)
            @disabled($disabled)
            @if ($helper) aria-describedby="{{ $fieldId }}-help" @endif
            {{ $attributes->class([
                'block min-w-0 w-full flex-1 rounded-s-lg rounded-e-none border border-base-300 bg-base-100 text-base-content focus:z-10 focus:border-primary focus:ring-primary disabled:opacity-50',
                $sizeClasses,
            ]) }}
        >
        <button
            type="button"
            class="js-clipboard -ms-px inline-flex shrink-0 items-center justify-center gap-2 rounded-e-lg border border-base-300 bg-base-100 text-base-content hover:bg-base-200 focus-visible:z-10 focus-visible:outline-2 focus-visible:outline-primary disabled:pointer-events-none disabled:opacity-50 {{ $sizeClasses }}"
            data-clipboard-target="#{{ $fieldId }}"
            data-clipboard-action="copy"
            data-clipboard-success-text="{{ $successText }}"
            @disabled($disabled)
        >
            <svg class="js-clipboard-default size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect width="8" height="4" x="8" y="2" rx="1" />
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
            </svg>
            <svg class="js-clipboard-success hidden size-4 shrink-0 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m20 6-11 11-5-5" />
            </svg>
            <span class="js-clipboard-success-text whitespace-nowrap" aria-live="polite">{{ $copyText }}</span>
        </button>
    </div>

    @if ($helper)
        <p id="{{ $fieldId }}-help" class="mt-2 text-sm text-base-content/60">{{ $helper }}</p>
    @endif
</div>
