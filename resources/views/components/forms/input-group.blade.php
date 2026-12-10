@props(['name' => null, 'label' => null, 'helper' => null, 'error' => null, 'size' => 'md', 'rows' => null])

@php
    $sizes = ['sm' => 'text-xs', 'md' => 'sm:text-sm', 'lg' => 'text-base'];
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($label)
        <div class="mb-2 text-sm font-medium text-foreground">{{ $label }}</div>
    @endif

    <div {{ $attributes->class([
        'flex w-full rounded-lg shadow-2xs [&>*]:min-w-0 [&>*]:rounded-none [&>*:first-child]:rounded-s-lg [&>*:last-child]:rounded-e-lg [&>*:not(:first-child)]:-ms-px',
        $sizes[$size] ?? $sizes['md'],
    ]) }}>
        @isset($leading){{ $leading }}@endisset
        {{ $slot }}
        @isset($trailing){{ $trailing }}@endisset
    </div>

    <p data-form-error aria-hidden="{{ $error ? 'false' : 'true' }}" @class(['mt-2 text-sm text-destructive', 'hidden' => ! $error])>{{ $error }}</p>
    @if ($helper && ! $error)
        <p class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
    @endif
</div>
