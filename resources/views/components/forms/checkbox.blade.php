@props([
    'id' => null, 'name' => null, 'value' => '1', 'label' => null, 'description' => null,
    'error' => null, 'variant' => 'default', 'align' => 'start',
    'checked' => false, 'indeterminate' => false, 'disabled' => false, 'required' => false, 'rows' => null,
])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $isCard = in_array($variant, ['card', 'list'], true);
@endphp

<label @class([
    \App\Support\TailwindRows::classes($rows),
    'flex cursor-pointer gap-3',
    'rounded-xl border border-layer-line bg-layer p-4 hover:bg-layer-hover' => $isCard,
    'items-start' => $align === 'start',
    'items-center' => $align === 'center',
    'justify-between' => $align === 'end',
    'cursor-not-allowed opacity-50' => $disabled,
]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($align !== 'end')
        <input data-form-control @if($fieldId) id="{{ $fieldId }}" @endif @if($name) name="{{ $name }}" @endif value="{{ $value }}" type="checkbox" @checked($checked) @disabled($disabled) @if($required) required @endif @if($indeterminate) data-indeterminate="true" @endif @if($errorMessage) aria-invalid="true" @endif {{ $attributes->class(['mt-0.5 shrink-0 rounded border-line-2 text-primary focus:ring-primary-focus disabled:pointer-events-none', 'border-destructive' => $errorMessage]) }}>
    @endif
    <span class="grow">
        @if ($label)<span class="block text-sm font-medium text-foreground">{{ $label }}</span>@endif
        @if ($description)<span class="block text-sm text-muted-foreground-1">{{ $description }}</span>@endif
        {{ $slot }}
        <span data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-1 block text-sm text-destructive', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</span>
    </span>
    @if ($align === 'end')
        <input data-form-control @if($fieldId) id="{{ $fieldId }}" @endif @if($name) name="{{ $name }}" @endif value="{{ $value }}" type="checkbox" @checked($checked) @disabled($disabled) @if($required) required @endif @if($indeterminate) data-indeterminate="true" @endif @if($errorMessage) aria-invalid="true" @endif {{ $attributes->class(['shrink-0 rounded border-line-2 text-primary focus:ring-primary-focus disabled:pointer-events-none', 'border-destructive' => $errorMessage]) }}>
    @endif
</label>
