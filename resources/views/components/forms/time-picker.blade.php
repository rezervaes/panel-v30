@props ([
    'id' => null, 'name' => null, 'label' => null, 'helper' => null, 'error' => null,
    'value' => null, 'min' => null, 'max' => null, 'step' => null,
    'size' => 'md', 'rows' => null, 'disabled' => false, 'readonly' => false, 'required' => false,
])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $sizes = [
        'xs' => 'py-1.5 px-2.5 text-sm',
        'sm' => 'py-2 px-3 text-sm',
        'md' => 'py-2.5 sm:py-3 px-4 sm:text-sm',
        'lg' => 'p-4 sm:text-base',
    ];
   @endphp

<div @class (['w-full', \App\Support\TailwindRows::classes($rows)]) @if ($name) data-form-field="{{ $name }}" @endif>
  @if ($label)
    <label @if ($fieldId) for="{{ $fieldId }}" @endif class="mb-2 block text-sm font-medium text-foreground">{{ $label }}</label>
  @endif
  <input
    @if ($fieldId) id="{{ $fieldId }}" @endif
    @if ($name) name="{{ $name }}" @endif
    type="time"
    @if (!is_null($value)) value="{{ $value }}" @endif
    @if (!is_null($min)) min="{{ $min }}" @endif
    @if (!is_null($max)) max="{{ $max }}" @endif
    @if (!is_null($step)) step="{{ $step }}" @endif
    @if ($disabled) disabled @endif
    @if ($readonly) readonly @endif
    @if ($required) required @endif
    @if ($errorMessage) aria-invalid="true" @endif
    data-form-control
    {{ $attributes->class([
            'block w-full rounded-lg border border-layer-line bg-layer text-foreground focus:border-primary-focus focus:ring-primary-focus disabled:pointer-events-none disabled:opacity-50',
            $sizes[$size] ?? $sizes['md'],
            'border-destructive focus:border-destructive focus:ring-destructive' => $errorMessage,
        ]) }}
  />
  <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class (['mt-2 text-sm text-destructive', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
  @if ($helper && ! $errorMessage)
    <p class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
  @endif
</div>
