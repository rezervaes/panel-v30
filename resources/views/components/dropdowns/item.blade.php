@props(['href' => null, 'type' => 'button'])

@php
    $tag = $href !== null ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if ($href !== null) href="{{ $href }}" @else type="{{ $type }}" @endif
    role="menuitem"
    {{ $attributes->class(['flex w-full items-center gap-x-3.5 py-2 px-3 rounded-lg text-start text-sm text-dropdown-item-foreground hover:bg-dropdown-item-hover focus:outline-hidden focus:bg-dropdown-item-focus disabled:opacity-50 disabled:pointer-events-none']) }}>
    {{ $slot }}
</{{ $tag }}>
