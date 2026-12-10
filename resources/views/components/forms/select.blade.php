@props([
    'id' => null,
    'name' => null,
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
    'size' => 'md',
    'rows' => null,
    'pill' => false,
    'disabled' => false,
    'required' => false,
    'config' => [],
])

@php
   $fieldId = $id ?? $name;
   $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
   $toggleSizes = [
       'sm' => 'py-2 px-3 pe-9 text-sm',
       'md' => 'py-2.5 sm:py-3 px-4 pe-9 text-sm',
       'lg' => 'p-4 pe-9 text-base',
   ];

   $toggleClasses = implode(' ', [
       'hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative flex w-full cursor-pointer items-center text-nowrap border text-start hover:bg-layer-hover focus:bg-layer-focus focus:outline-hidden',
       $toggleSizes[$size] ?? $toggleSizes['md'],
       $pill ? 'rounded-full' : 'rounded-lg',
       $errorMessage ? 'border-destructive bg-layer text-layer-foreground ring-destructive' : 'border-layer-line bg-layer text-layer-foreground',
   ]);

   $wrapperClasses = implode(' ', [
       'hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative flex min-h-11.5 w-full flex-wrap items-center border bg-layer ps-0.5 pe-9 text-start text-sm hover:bg-layer-hover focus:bg-layer-focus',
       $pill ? 'rounded-3xl' : 'rounded-lg',
       $errorMessage ? 'border-destructive ring-destructive' : 'border-layer-line',
   ]);

   $checkIcon = '<svg class="shrink-0 size-3.5 text-primary" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
   $chevronIcon =
       '<div class="absolute top-1/2 inset-e-3 -translate-y-1/2"><svg class="shrink-0 size-3.5 text-muted-foreground-1" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg></div>';

   $selectConfig = [
       'placeholder' => $placeholder,
       'toggleTag' => '<button type="button" aria-expanded="false"></button>',
       'toggleClasses' => $toggleClasses,
       'dropdownClasses' =>
           'mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-select border rounded-lg shadow-xl overflow-hidden overflow-y-auto [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb',
       'optionClasses' => 'hs-selected:bg-primary hs-selected:text-white py-2 px-4 w-full text-sm text-select-item-foreground cursor-pointer hover:bg-select-item-hover rounded-lg focus:outline-hidden focus:bg-select-item-focus hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50',
       'optionTemplate' => '<div class="flex justify-between items-center w-full"><span data-title></span><span class="hidden hs-selected:block">' . $checkIcon . '</span></div>',
       'optgroupTag' => '<div></div>',
       'optgroupClasses' => 'py-2 px-4 w-full text-xs font-semibold text-primary uppercase',
       'extraMarkup' => $chevronIcon,
       'optionAllowEmptyOption' => $allowEmpty || $emptyOption !== null,
   ];

   if ($searchable) {
       $selectConfig += [
           'hasSearch' => true,
           'searchPlaceholder' => $searchPlaceholder,
           'searchClasses' => 'block w-full sm:text-sm bg-transparent border-layer-line rounded-md text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus py-1.5 sm:py-2 px-3',
           'searchWrapperClasses' => 'bg-select p-2 -mx-1 sticky top-0',
       ];
   }

   if ($tags) {
       $selectConfig['mode'] = 'tags';
       $selectConfig['wrapperClasses'] = $wrapperClasses;
       $selectConfig['tagsItemTemplate'] =
           '<div class="flex flex-nowrap items-center text-nowrap relative z-10 bg-layer border border-layer-line rounded-full p-1 m-1"><span class="whitespace-nowrap text-foreground ps-1" data-title></span><span class="inline-flex shrink-0 justify-center items-center size-5 ms-2 rounded-full bg-surface text-surface-foreground hover:bg-surface-hover text-sm cursor-pointer" data-remove>×</span></div>';
       $selectConfig['tagsInputClasses'] = 'py-2.5 sm:py-3 px-2 min-w-20 rounded-md order-1 bg-transparent border-transparent text-foreground placeholder:text-muted-foreground-1 focus:ring-0 sm:text-sm outline-hidden';
       unset($selectConfig['toggleTag'], $selectConfig['toggleClasses']);
   }

   if ($counter !== false) {
       $selectConfig['toggleCountText'] = is_string($counter) ? $counter : 'seleccionados';
   }

   if ($fixedPlacement) {
       $selectConfig['dropdownVerticalFixedPlacement'] = $fixedPlacement;
   }

   $selectConfig = array_replace($selectConfig, $config);
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) @if ($name) data-form-field="{{ $name }}" @endif>
   @if ($label)
      <label @if ($fieldId) for="{{ $fieldId }}" @endif class="{{ $labelHidden ? 'sr-only' : 'mb-2 block text-sm font-medium text-foreground' }}">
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

   <p data-form-error @if ($fieldId) id="{{ $fieldId }}-error" @endif aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-destructive', 'hidden' => !$errorMessage])>{{ $errorMessage }}</p>
   @if ($helper && !$errorMessage)
      <p class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
   @endif
</div>
