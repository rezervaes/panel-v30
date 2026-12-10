@props ([
    'id' => null, 'name' => null, 'value' => '1', 'label' => null, 'description' => null,
    'error' => null, 'size' => null, 'color' => 'primary', 'square' => false, 'icons' => false,
    'checked' => false, 'disabled' => false, 'required' => false, 'rows' => null,
    'enableFields' => [],
])

@aware(['size' => 'md'])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $sizes = [
        'sm' => ['track' => 'w-9 h-5', 'thumb' => 'size-4 peer-checked:translate-x-full'],
        'md' => ['track' => 'w-11 h-6', 'thumb' => 'size-5 peer-checked:translate-x-full'],
        'lg' => ['track' => 'w-14 h-7', 'thumb' => 'size-6 peer-checked:translate-x-[1.75rem]'],
    ];
    $colors = ['primary' => 'peer-checked:bg-primary', 'success' => 'peer-checked:bg-success', 'danger' => 'peer-checked:bg-error'];
    $currentSize = $sizes[$size] ?? $sizes['md'];
    $enabledFieldNames = array_values(array_filter((array) $enableFields, static fn ($name) => is_string($name) && $name !== ''));
@endphp

<label @class ([\App\Support\TailwindRows::classes($rows), 'inline-flex cursor-pointer items-start gap-3 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-50']) @if ($name) data-form-field="{{ $name }}" @endif>
  <span class="relative mt-0.5 inline-flex shrink-0">
    <input
      data-form-control
      @if ($enabledFieldNames) data-switch-enable-fields="{{ json_encode($enabledFieldNames) }}" @endif
      class="peer sr-only"
      @if ($fieldId) id="{{ $fieldId }}" @endif
      @if ($name) name="{{ $name }}" @endif
      value="{{ $value }}"
      type="checkbox"
      role="switch"
      @checked ($checked)
      @disabled ($disabled)
      @if ($required) required @endif
      @if ($errorMessage) aria-invalid="true" @endif
      {{ $attributes }}
    />
    <span class="{{ $currentSize['track'] }} {{ $colors[$color] ?? $colors['primary'] }} block bg-base-400 transition-colors {{ $square ? 'rounded-md' : 'rounded-full' }}"></span>
    <span class="{{ $currentSize['thumb'] }} pointer-events-none absolute start-0.5 top-1/2 -translate-y-1/2 bg-base-100 shadow-xs transition-transform {{ $square ? 'rounded-sm' : 'rounded-full' }}"></span>
    @if ($icons)
      <span class="pointer-events-none absolute inset-0 flex items-center justify-around text-[9px] font-bold text-base-content/60"><span>×</span><span>✓</span></span>
    @endif
  </span>
  @if ($name || $label || $description || $errorMessage || ! $slot->isEmpty())
    <span>
      @if ($label)
        <span class="block text-sm font-medium text-base-content">{{ $label }}</span>
      @endif
      @if ($description)
        <span class="mt-1 block text-sm text-base-content/60">{{ $description }}</span>
      @endif
      {{ $slot }}
      <span data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class (['mt-1 block text-sm text-error', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</span>
    </span>
  @endif
</label>
