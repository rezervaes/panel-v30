@props([
    'id' => null,
    'name' => 'avatar',
    'label' => null,
    'helper' => null,
    'error' => null,
    'preview' => null,
    'alt' => 'Vista previa del avatar',
    'accept' => 'image/png,image/jpeg,image/webp,image/gif',
    'maxSize' => 5,
    'size' => null,
    'shape' => 'circle',
    'buttonLabel' => 'Seleccionar imagen',
    'changeLabel' => 'Cambiar imagen',
    'removeLabel' => 'Quitar selección',
    'rows' => null,
    'disabled' => false,
    'required' => false,
])

@aware(['size' => 'md'])

@php
   $fieldId = $id ?? preg_replace('/[^A-Za-z0-9_-]/', '-', $name ?: 'avatar');
   $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
   $sizes = [
       'sm' => ['preview' => 'size-12', 'icon' => 'size-6'],
       'md' => ['preview' => 'size-15', 'icon' => 'size-8'],
       'lg' => ['preview' => 'size-18', 'icon' => 'size-10'],
       'xl' => ['preview' => 'size-21', 'icon' => 'size-12'],
   ];
   $currentSize = $sizes[$size] ?? $sizes['md'];
   $shapeClass = $shape === 'rounded' ? 'rounded-xl' : 'rounded-full';
@endphp

<div
   @class(['w-full', \App\Support\TailwindRows::classes($rows)])
   data-form-field="{{ $name }}"
   data-avatar-input
   data-avatar-initial-preview="{{ $preview ?: '' }}"
   data-avatar-max-size="{{ $maxSize }}">
   @if ($label)
      <label for="{{ $fieldId }}" class="mb-2 block text-sm font-medium text-base-content">{{ $label }}</label>
   @endif

   <div class="flex flex-wrap items-center gap-4">
      <div class="{{ $currentSize['preview'] }} {{ $shapeClass }} relative shrink-0 overflow-hidden border border-base-300 bg-base-200">
         <img
            src="{{ $preview ?: '' }}"
            alt="{{ $alt }}"
            data-avatar-preview
            @class(['size-full object-cover', 'hidden' => !$preview])>

         <div data-avatar-placeholder @class([
             'flex size-full items-center justify-center text-base-content/60',
             'hidden' => $preview,
         ])>
            <svg class="{{ $currentSize['icon'] }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
               <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
               <circle cx="12" cy="7" r="4" />
            </svg>
         </div>
      </div>

      <div class="min-w-0 space-y-2">
         <label
            for="{{ $fieldId }}"
            data-form-control
            class="inline-flex cursor-pointer items-center justify-center gap-x-2 rounded-lg border border-base-300 bg-base-100 {{ \App\Support\FormControlSize::classes($size === 'xl' ? 'lg' : $size) }} font-medium text-base-content shadow-2xs hover:bg-base-200 focus-within:outline-hidden focus-within:ring-2 focus-within:ring-primary has-[:disabled]:pointer-events-none has-[:disabled]:opacity-50">
            <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
               <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
               <polyline points="17 8 12 3 7 8" />
               <line x1="12" x2="12" y1="3" y2="15" />
            </svg>
            <span data-avatar-button-label>{{ $preview ? $changeLabel : $buttonLabel }}</span>
            <input
               id="{{ $fieldId }}"
               name="{{ $name }}"
               type="file"
               accept="{{ $accept }}"
               data-avatar-file
               data-button-label="{{ $buttonLabel }}"
               data-change-label="{{ $changeLabel }}"
               @if ($disabled) disabled @endif
               @if ($required) required @endif
               @if ($errorMessage) aria-invalid="true" @endif
               {{ $attributes->class('sr-only') }}>
         </label>
      </div>
   </div>

   <p data-avatar-client-error class="mt-2 hidden text-sm text-error" role="alert"></p>
   <p data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-error', 'hidden' => !$errorMessage])>{{ $errorMessage }}</p>

   @if ($helper && !$errorMessage)
      <p class="mt-2 text-sm text-base-content/60">{{ $helper }}</p>
   @endif
</div>
