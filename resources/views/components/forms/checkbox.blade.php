@props([
    'size' => null,
    'id' => null, 'name' => null, 'value' => '1', 'label' => null, 'description' => null,
    'error' => null, 'variant' => 'default', 'align' => 'start',
    'checked' => false, 'indeterminate' => false, 'disabled' => false, 'required' => false, 'rows' => null,
])

@aware(['size' => 'md'])

@php
    $sizes = ['sm' => ['control' => 'size-3.5', 'text' => 'text-xs', 'card' => 'p-3'], 'md' => ['control' => 'size-4', 'text' => 'text-sm', 'card' => 'p-4'], 'lg' => ['control' => 'size-5', 'text' => 'text-base', 'card' => 'p-5']];
    $sizing = $sizes[$size] ?? $sizes['md'];
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $isCard = in_array($variant, ['card', 'list'], true);
@endphp

<label @class([
    \App\Support\TailwindRows::classes($rows),
    'flex cursor-pointer gap-3',
    'rounded-xl border border-base-300 bg-base-100 hover:bg-base-200' => $isCard,
    $sizing['card'] => $isCard,
    'items-start' => $align === 'start',
    'items-center' => $align === 'center',
    'justify-between' => $align === 'end',
    'cursor-not-allowed opacity-50' => $disabled,
]) @if($name) data-form-field="{{ $name }}" @endif>
    @if ($align !== 'end')
        <input data-form-control @if($fieldId) id="{{ $fieldId }}" @endif @if($name) name="{{ $name }}" @endif value="{{ $value }}" type="checkbox" @checked($checked) @disabled($disabled) @if($required) required @endif @if($indeterminate) data-indeterminate="true" @endif @if($errorMessage) aria-invalid="true" @endif {{ $attributes->class([$sizing['control'], 'mt-0.5 shrink-0 rounded border-base-400 bg-base-100 checked:bg-primary indeterminate:bg-primary text-primary focus:ring-offset-base-100 focus:ring-primary disabled:pointer-events-none', 'border-error' => $errorMessage]) }}>
    @endif
    <span class="grow">
        @if ($label)<span class="block {{ $sizing['text'] }} font-medium text-base-content">{{ $label }}</span>@endif
        @if ($description)<span class="block text-sm text-base-content/60">{{ $description }}</span>@endif
        {{ $slot }}
        <span data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-1 block text-sm text-error', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</span>
    </span>
    @if ($align === 'end')
        <input data-form-control @if($fieldId) id="{{ $fieldId }}" @endif @if($name) name="{{ $name }}" @endif value="{{ $value }}" type="checkbox" @checked($checked) @disabled($disabled) @if($required) required @endif @if($indeterminate) data-indeterminate="true" @endif @if($errorMessage) aria-invalid="true" @endif {{ $attributes->class([$sizing['control'], 'shrink-0 rounded border-base-400 bg-base-100 checked:bg-primary indeterminate:bg-primary text-primary focus:ring-offset-base-100 focus:ring-primary disabled:pointer-events-none', 'border-error' => $errorMessage]) }}>
    @endif
</label>
