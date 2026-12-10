@props(['name', 'id' => null, 'label' => null, 'size' => 'md', 'rows' => null, 'min' => 0, 'max' => 20, 'initial' => 1, 'addText' => 'Añadir grupo', 'removeText' => 'Eliminar grupo'])

@php
   $fieldId = $id ?? 'repeater-' . \Illuminate\Support\Str::uuid();
   $minimum = max(0, (int) $min);
   $maximum = max($minimum, (int) $max);
@endphp

<fieldset id="{{ $fieldId }}" data-repeater data-repeater-name="{{ $name }}"
   data-repeater-min="{{ $minimum }}" data-repeater-max="{{ $maximum }}"
   data-repeater-initial="{{ min($maximum, max($minimum, (int) $initial)) }}"
   data-form-field="{{ $name }}"
   {{ $attributes->class(['w-full min-w-0', \App\Support\TailwindRows::classes($rows)]) }}>
   @if ($label)
      <legend class="mb-2 text-sm font-medium text-base-content">{{ $label }}</legend>
   @endif
   <div data-repeater-items class="space-y-3"></div>
   <template data-repeater-template>
      <div data-repeater-item class="rounded-lg border border-base-300 p-3">
         <div class="mb-3 flex items-center justify-between gap-3">
            <span data-repeater-heading class="text-sm font-medium" aria-live="polite"></span>
            <x-buttons.button type="button" size="sm" variant="link" slim size="sm" color="danger" data-repeater-remove>
               {{ $removeText }}
            </x-buttons.button>
         </div>
         <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">{{ $slot }}</div>
      </div>
   </template>
   <p data-form-error aria-hidden="true" class="mt-2 hidden text-sm text-error"></p>
   <div class="mt-3">
      <x-buttons.button type="button" :size="$size" color="neutral" data-repeater-add>{{ $addText }}</x-buttons.button>
   </div>
</fieldset>
