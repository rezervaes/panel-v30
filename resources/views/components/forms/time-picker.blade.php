@props ([
    'id' => null, 'name' => null, 'label' => null, 'helper' => null, 'error' => null,
    'value' => null, 'min' => null, 'max' => null, 'step' => null,
    'size' => null, 'rows' => null, 'disabled' => false, 'readonly' => false, 'required' => false,
])

@aware(['size' => 'md'])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $sizes = \App\Support\FormControlSize::CLASSES;
   @endphp

<div @class (['w-full', \App\Support\TailwindRows::classes($rows)]) @if ($name) data-form-field="{{ $name }}" @endif>
  @if ($label)
    <label @if ($fieldId) for="{{ $fieldId }}" @endif class="mb-2 block text-sm font-medium text-base-content">{{ $label }}</label>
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
            'block w-full rounded-lg border border-base-300 bg-base-100 text-base-content focus:border-primary focus:ring-primary disabled:pointer-events-none disabled:opacity-50',
            $sizes[$size] ?? $sizes['md'],
            'border-error focus:border-error focus:ring-error' => $errorMessage,
        ]) }}
  />
  <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class (['mt-2 text-sm text-error', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</p>
  @if ($helper && ! $errorMessage)
    <p class="mt-2 text-sm text-base-content/60">{{ $helper }}</p>
  @endif
</div>
