@props([
    'id' => null,
    'label' => 'Acciones',
    'trigger' => 'hover',
    'size' => 'md',
    'disabled' => false,
])

@php
    $dropdownId = $id ?? 'dropdown-'.\Illuminate\Support\Str::uuid();
    $buttonId = $dropdownId.'-toggle';
    $menuId = $dropdownId.'-menu';
@endphp

<div id="{{ $dropdownId }}" {{ $attributes->class([
    'hs-dropdown relative inline-flex',
    '[--trigger:hover]' => $trigger === 'hover',
    '[--trigger:click]' => $trigger !== 'hover',
]) }}>
    <x-buttons.button id="{{ $buttonId }}" type="button" variant="outline" color="neutral" :size="$size" :disabled="$disabled"
        class="hs-dropdown-toggle"
        aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $menuId }}">
        {{ $label }}
        <svg class="hs-dropdown-open:rotate-180 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m6 9 6 6 6-6" />
        </svg>
    </x-buttons.button>

    <div id="{{ $menuId }}"
        class="hs-dropdown-menu z-50 transition-[opacity,margin] duration-150 hs-dropdown-open:opacity-100 opacity-0 hidden min-w-60 bg-dropdown border border-dropdown-line shadow-md rounded-lg mt-2 after:h-4 after:absolute after:-bottom-4 after:inset-s-0 after:w-full before:h-4 before:absolute before:-top-4 before:inset-s-0 before:w-full"
        role="menu" aria-orientation="vertical" aria-labelledby="{{ $buttonId }}">
        <div class="p-1 space-y-0.5">
            {{ $slot }}
        </div>
    </div>
</div>
