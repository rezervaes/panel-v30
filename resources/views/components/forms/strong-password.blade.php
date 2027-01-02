@props([
    'id' => null,
    'size' => 'md',
    'name' => 'password',
    'label' => null,
    'labelHidden' => false,
    'helper' => null,
    'error' => null,
    'placeholder' => 'Introduce una contraseña',
    'autocomplete' => 'new-password',
    'minLength' => 6,
    'mode' => 'popover',
    'popoverSpace' => 10,
    'checksExclude' => [],
    'specialCharactersSet' => null,
    'title' => 'Tu contraseña debe contener:',
    'rows' => null,
    'disabled' => false,
    'readonly' => false,
    'required' => false,
    'config' => [],
])

@php
   $fieldId = $id ?? preg_replace('/[^A-Za-z0-9_-]/', '-', $name ?: 'password');
   $componentKey = $fieldId;
   $popoverId = $componentKey . '-strong-password-popover';
   $indicatorId = $componentKey . '-strong-password-indicator';
   $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);

   $rules = [
       'min-length' => "Mínimo {$minLength} caracteres.",
       'lowercase' => 'Debe contener una letra minúscula.',
       'uppercase' => 'Debe contener una letra mayúscula.',
       'numbers' => 'Debe contener un número.',
       'special-characters' => 'Debe contener un carácter especial.',
   ];

   $strongPasswordConfig = [
       'target' => '#' . $fieldId,
       'hints' => '#' . $popoverId,
       'stripClasses' => 'hs-strong-password:opacity-100 hs-strong-password-accepted:bg-success h-2 flex-auto rounded-full bg-primary opacity-50 mx-1',
       'minLength' => (int) $minLength,
       'mode' => $mode,
       'popoverSpace' => (int) $popoverSpace,
       'checksExclude' => array_values($checksExclude),
   ];

   if ($specialCharactersSet) {
       $strongPasswordConfig['specialCharactersSet'] = $specialCharactersSet;
   }

   $strongPasswordConfig = array_replace($strongPasswordConfig, $config);

   $sizes = [
       'xs' => 'py-1.5 px-2.5 text-sm',
       'sm' => 'py-2 px-3 text-sm',
       'md' => 'py-2.5 sm:py-3 px-4 sm:text-sm',
       'lg' => 'p-4 sm:text-base',
   ];
@endphp

<div @class(['w-full', \App\Support\TailwindRows::classes($rows)]) data-form-field="{{ $name }}">
   @if ($label)
      <label for="{{ $fieldId }}" class="{{ $labelHidden ? 'sr-only' : 'mb-2 block text-sm font-medium text-foreground' }}">
         {{ $label }}
      </label>
   @endif

   <div class="relative">
      <input id="{{ $fieldId }}" name="{{ $name }}" type="password" placeholder="{{ $placeholder }}" autocomplete="{{ $autocomplete }}" @if ($disabled) disabled @endif @if ($readonly) readonly @endif
         @if ($required) required @endif @if ($errorMessage) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @endif data-form-control
         {{ $attributes->class([
             $sizes[$size] ?? $sizes['md'],
             'block w-full rounded-md border bg-layer text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus disabled:pointer-events-none disabled:opacity-50',
             'border-layer-line' => !$errorMessage,
             'border-destructive focus:border-destructive focus:ring-destructive' => $errorMessage,
         ]) }}>

      <div id="{{ $popoverId }}" @class([
          'z-10 w-full rounded-lg border border-popover-line bg-popover p-4 shadow-xl',
          'hidden absolute' => $mode === 'popover',
          'mt-2' => $mode !== 'popover',
      ])>
         <div id="{{ $indicatorId }}" data-hs-strong-password="{{ json_encode($strongPasswordConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}" class="mt-2 -mx-1 flex"></div>

         @if ($title)
            <h4 class="mt-3 text-sm font-semibold text-foreground">{{ $title }}</h4>
         @endif

         <ul class="space-y-1 text-sm text-muted-foreground-1">
            @foreach ($rules as $rule => $ruleText)
               @continue(in_array($rule, $checksExclude, true))
               <li data-hs-strong-password-hints-rule-text="{{ $rule }}" class="hs-strong-password-active:text-success flex items-center gap-x-2">
                  <span class="hidden" data-check aria-hidden="true">
                     <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                     </svg>
                  </span>
                  <span data-uncheck aria-hidden="true">
                     <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                     </svg>
                  </span>
                  {{ $ruleText }}
               </li>
            @endforeach
         </ul>
      </div>
   </div>

   <p data-form-error id="{{ $fieldId }}-error" aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class(['mt-2 text-sm text-destructive', 'hidden' => !$errorMessage])>{{ $errorMessage }}</p>

   @if ($helper && !$errorMessage)
      <p class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
   @endif
</div>
