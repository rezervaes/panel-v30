@props ([
    'id' => null, 'name' => null, 'value' => '1', 'label' => null, 'description' => null,
    'error' => null, 'size' => 'md', 'color' => 'primary', 'square' => false, 'icons' => false,
    'activate' => null, 'checked' => false, 'disabled' => false, 'required' => false, 'rows' => null,
])

@php
    $fieldId = $id ?? $name;
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $sizes = [
        'sm' => ['track' => 'w-9 h-5', 'thumb' => 'size-4 peer-checked:translate-x-full'],
        'md' => ['track' => 'w-11 h-6', 'thumb' => 'size-5 peer-checked:translate-x-full'],
        'lg' => ['track' => 'w-14 h-7', 'thumb' => 'size-6 peer-checked:translate-x-[1.75rem]'],
    ];
    $colors = ['primary' => 'peer-checked:bg-primary', 'success' => 'peer-checked:bg-success', 'danger' => 'peer-checked:bg-destructive'];
    $currentSize = $sizes[$size] ?? $sizes['md'];
@endphp

<label @class ([\App\Support\TailwindRows::classes($rows), 'inline-flex cursor-pointer items-start gap-3 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-50']) @if ($name) data-form-field="{{ $name }}" @endif>
  <span class="relative mt-0.5 inline-flex shrink-0">
    <input
      data-form-control
      class="peer sr-only"
      @if ($fieldId) id="{{ $fieldId }}" @endif
      @if ($name) name="{{ $name }}" @endif
      value="{{ $value }}"
      type="checkbox"
      role="switch"
      @if ($activate !== null) data-activate="{{ $activate }}" @endif
      @checked ($checked)
      @disabled ($disabled)
      @if ($required) required @endif
      @if ($errorMessage) aria-invalid="true" @endif
      {{ $attributes }}
    />
    <span class="{{ $currentSize['track'] }} {{ $colors[$color] ?? $colors['primary'] }} block bg-surface-2 transition-colors {{ $square ? 'rounded-md' : 'rounded-full' }}"></span>
    <span class="{{ $currentSize['thumb'] }} pointer-events-none absolute start-0.5 top-1/2 -translate-y-1/2 bg-layer shadow-xs transition-transform {{ $square ? 'rounded-sm' : 'rounded-full' }}"></span>
    @if ($icons)
      <span class="pointer-events-none absolute inset-0 flex items-center justify-around text-[9px] font-bold text-muted-foreground-1"><span>×</span><span>✓</span></span>
    @endif
  </span>
  @if ($name || $label || $description || $errorMessage || ! $slot->isEmpty())
    <span>
      @if ($label)
        <span class="block text-sm font-medium text-foreground">{{ $label }}</span>
      @endif
      @if ($description)
        <span class="mt-1 block text-sm text-muted-foreground-1">{{ $description }}</span>
      @endif
      {{ $slot }}
      <span data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class (['mt-1 block text-sm text-destructive', 'hidden' => ! $errorMessage])>{{ $errorMessage }}</span>
    </span>
  @endif
</label>
