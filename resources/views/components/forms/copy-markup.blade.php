@props([
    'id' => null,
    'name' => null,
    'label' => null,
    'placeholder' => 'Introduce un nombre',
    'limit' => 3,
    'rows' => null,
    'addText' => 'Añadir nombre',
    'showWhen' => null,
    'showWhenValue' => null,
])

@php
    $fieldId = $id ?? 'copy-markup-' . \Illuminate\Support\Str::uuid();
    $options = [
        'targetSelector' => '#' . $fieldId . '-item',
        'wrapperSelector' => '#' . $fieldId . '-items',
        'limit' => max(1, (int) $limit),
    ];
@endphp

<fieldset id="{{ $fieldId }}" data-copy-markup
    @if ($showWhen !== null)
        data-show-when="{{ $showWhen }}" data-show-when-value="{{ $showWhenValue }}" hidden disabled
    @endif
    {{ $attributes->class(['w-full', \App\Support\TailwindRows::classes($rows)]) }}>
    @if ($label)
        <p class="mb-2 block text-sm font-medium text-foreground">{{ $label }}</p>
    @endif
    <div id="{{ $fieldId }}-items" class="space-y-3">
        <div id="{{ $fieldId }}-item" class="relative">
            <input type="text" @if ($name) name="{{ $name }}" @endif aria-label="{{ $label ?? $placeholder }}" placeholder="{{ $placeholder }}" data-form-control class="block w-full rounded-lg border border-layer-line bg-layer py-2.5 ps-4 pe-8 text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus disabled:pointer-events-none disabled:opacity-50 sm:py-3 sm:text-sm">
            <button type="button" aria-label="Eliminar nombre" data-hs-copy-markup-delete-item class="absolute inset-e-2.5 top-1/2 inline-flex -translate-y-1/2 cursor-pointer text-red-400 disabled:pointer-events-none disabled:opacity-50">
                <svg aria-hidden="true" class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
            </button>
        </div>
    </div>
    <p class="mt-3 text-end">
        <button type="button" data-hs-copy-markup="{{ json_encode($options) }}" class="--prevent-on-load-init inline-flex items-center gap-x-1 rounded-full border border-dashed border-layer-line bg-layer px-2 py-1.5 text-xs font-medium text-layer-foreground hover:bg-layer-hover focus:bg-layer-focus focus:outline-hidden disabled:pointer-events-none disabled:opacity-50">
            <svg aria-hidden="true" class="size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            {{ $addText }}
        </button>
    </p>
    {{-- <div class="mt-4 flex flex-wrap gap-2">
        <button type="button" data-copy-markup-destroy class="inline-flex items-center gap-x-1 rounded-lg border border-layer-line bg-layer px-2 py-1 text-sm text-layer-foreground hover:bg-layer-hover focus:bg-layer-focus focus:outline-hidden disabled:pointer-events-none disabled:opacity-50">
            <svg aria-hidden="true" class="size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            Desactivar duplicación
        </button>
        <button type="button" data-copy-markup-reinitialize disabled class="inline-flex items-center gap-x-1 rounded-lg border border-surface-line bg-surface px-2 py-1 text-sm text-surface-foreground hover:bg-surface-hover focus:bg-surface-focus focus:outline-hidden disabled:pointer-events-none disabled:opacity-50">
            <svg aria-hidden="true" class="size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
            Reinicializar duplicación
        </button>
    </div> --}}
</fieldset>
