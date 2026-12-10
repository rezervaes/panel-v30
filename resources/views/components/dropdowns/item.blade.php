@props([
    'size' => null,
    'href' => null,
    'type' => 'button',
])

@aware(['size' => 'md'])

@php
    $sizes = ['sm' => 'gap-x-2 py-1.5 px-2 text-xs', 'md' => 'gap-x-3.5 py-2 px-3 text-sm', 'lg' => 'gap-x-4 py-3 px-4 text-base'];
    $tag = $href !== null ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if ($href !== null) href="{{ $href }}" @else type="{{ $type }}" @endif
    role="menuitem"
    {{ $attributes->class([$sizes[$size] ?? $sizes['md'], 'flex w-full items-center rounded-lg text-start text-base-content hover:bg-base-200 focus:outline-hidden focus:bg-base-200 disabled:opacity-50 disabled:pointer-events-none']) }}>
    {{ $slot }}
</{{ $tag }}>
