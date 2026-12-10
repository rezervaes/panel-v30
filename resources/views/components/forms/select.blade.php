@props([
    'id' => null,
    'name' => null,
    'value' => null,
    'label' => null,
    'labelHidden' => false,
    'helper' => null,
    'error' => null,
    'placeholder' => 'Selecciona una opción...',
    'searchable' => false,
    'searchPlaceholder' => 'Buscar...',
    'multiple' => false,
    'tags' => false,
    'counter' => false,
    'allowEmpty' => false,
    'emptyOption' => null,
    'emptyValue' => '',
    'emptyDisabled' => false,
    'fixedPlacement' => null,
    'size' => null,
    'rows' => null,
    'pill' => false,
    'disabled' => false,
    'required' => false,
    'config' => [],
])

@aware(['size' => 'md'])

@php
   $fieldId = $id ?? $name;
   $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
   $toggleSizes = \App\Support\FormControlSize::CLASSES;

   $itemSizes = ['sm' => 'py-1.5 px-3 text-xs', 'md' => 'py-2 px-4 text-sm', 'lg' => 'py-3 px-4 text-base'];
   $toggleClasses = implode(' ', [
       'hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative flex w-full cursor-pointer items-center text-nowrap border text-start hover:bg-base-200 focus:bg-base-200 focus:outline-hidden',
       ($toggleSizes[$size] ?? $toggleSizes['md']).' pe-9',
       $pill ? 'rounded-full' : 'rounded-lg',
       $errorMessage ? 'border-error bg-base-100 text-base-content ring-error' : 'border-base-300 bg-base-100 text-base-content',
   ]);

   $wrapperClasses = implode(' ', [
       'hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative flex w-full flex-wrap items-center border bg-base-100 gap-1 text-start hover:bg-base-200 focus:bg-base-200',
       ($toggleSizes[$size] ?? $toggleSizes['md']).' pe-9',
       $pill ? 'rounded-3xl' : 'rounded-lg',
       $errorMessage ? 'border-error ring-error' : 'border-base-300',
   ]);

   $checkIcon = '<svg class="shrink-0 size-3.5 text-primary" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
   $chevronIcon =
       '<div class="absolute top-1/2 inset-e-3 -translate-y-1/2"><svg class="shrink-0 size-3.5 text-base-content/60" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg></div>';

   $selectConfig = [
       'placeholder' => $placeholder,
       'toggleTag' => '<button type="button" aria-expanded="false"></button>',
       'toggleClasses' => $toggleClasses,
       'dropdownClasses' =>
           'mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-base-100 border rounded-lg shadow-xl overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-base-200 [&::-webkit-scrollbar-thumb]:bg-base-500',
       'optionClasses' => 'hs-selected:bg-primary hs-selected:text-primary-content '.($itemSizes[$size] ?? $itemSizes['md']).' w-full text-base-content cursor-pointer hover:bg-base-200 rounded-lg focus:outline-hidden focus:bg-base-200 hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50',
       'optionTemplate' => '<div class="flex w-full items-center justify-between gap-3"><div class="flex min-w-0 flex-col gap-1"><span data-title></span><span class="text-xs opacity-70 empty:hidden" data-description></span></div><span class="hidden shrink-0 hs-selected:block">' . $checkIcon . '</span></div>',
       'optgroupTag' => '<div></div>',
       'optgroupClasses' => ($itemSizes[$size] ?? $itemSizes['md']).' w-full font-semibold text-primary uppercase',
       'extraMarkup' => $chevronIcon,
       'optionAllowEmptyOption' => $allowEmpty || $emptyOption !== null,
   ];

   if ($searchable) {
       $selectConfig += [
           'hasSearch' => true,
           'searchPlaceholder' => $searchPlaceholder,
           'searchClasses' => ($toggleSizes[$size] ?? $toggleSizes['md']).' block w-full bg-transparent border-base-300 rounded-md text-base-content placeholder:text-base-content/60 focus:border-primary focus:ring-primary',
           'searchWrapperClasses' => 'bg-base-100 p-2 -mx-1 sticky top-0',
       ];
   }

   if ($tags) {
       $selectConfig['mode'] = 'tags';
       $selectConfig['wrapperClasses'] = $wrapperClasses;
       $selectConfig['tagsItemTemplate'] =
           '<div class="flex flex-nowrap items-center text-nowrap relative z-10 bg-base-100 ring-1 ring-inset ring-base-300 rounded-full px-1"><span class="whitespace-nowrap text-base-content ps-1" data-title></span><span class="inline-flex shrink-0 justify-center items-center size-4 ms-2 rounded-full bg-base-200 text-base-content hover:bg-base-200 text-sm cursor-pointer" data-remove>×</span></div>';
       $selectConfig['tagsInputClasses'] = 'p-0 border-0 text-inherit leading-[inherit] min-w-20 rounded-md order-1 bg-transparent border-transparent text-base-content placeholder:text-base-content/60 focus:ring-0 outline-hidden';
       unset($selectConfig['toggleTag'], $selectConfig['toggleClasses']);
   }

   if ($counter !== false) {
       $selectConfig['toggleCountText'] = is_string($counter) ? $counter : 'seleccionados';
   }

   if ($fixedPlacement) {
       $selectConfig['dropdownVerticalFixedPlacement'] = $fixedPlacement;
   }

   $selectConfig = array_replace($selectConfig, $config);

   $oldKey = $name ? trim(str_replace(['[', ']'], ['.', ''], $name), '.') : null;
   $selectedValue = $oldKey ? old($oldKey, $value) : $value;
   if ($selectedValue !== null) {
       $selectConfig['value'] = \App\Support\SelectValue::normalize($selectedValue, $multiple || $tags);
   }
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) @if ($name) data-form-field="{{ $name }}" @endif>
   @if ($label)
      <label @if ($fieldId) for="{{ $fieldId }}" @endif class="{{ $labelHidden ? 'sr-only' : 'mb-2 block text-sm font-medium text-base-content' }}">
         {{ $label }}
      </label>
   @endif

   <select
      @if ($fieldId) id="{{ $fieldId }}" @endif
      @if ($name) name="{{ $name }}" @endif
      @if ($multiple || $tags) multiple @endif
      @if ($disabled) disabled @endif
      @if ($required) required @endif
      @if ($errorMessage) aria-invalid="true" @if ($fieldId) aria-describedby="{{ $fieldId }}-error" @endif @endif
      data-hs-select="{{ json_encode($selectConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}"
      data-form-control
      {{ $attributes->class('hidden') }}
      >
      @if ($emptyOption !== null && !$slot->hasActualContent())
         <option value="{{ $emptyValue }}" @disabled($emptyDisabled)>{{ $emptyOption }}</option>
      @endif
      {{ $slot }}
   </select>

   <p data-form-error @if ($fieldId) id="{{ $fieldId }}-error" @endif aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-error', 'hidden' => !$errorMessage])>{{ $errorMessage }}</p>
   @if ($helper && !$errorMessage)
      <p class="mt-2 text-sm text-base-content/60">{{ $helper }}</p>
   @endif
</div>
