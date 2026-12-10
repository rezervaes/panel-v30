@props([
    'name' => 'fecha',
    'id' => null,
    'value' => null,
    'label' => null,
    'locale' => 'es-ES',
    'min' => null,
    'max' => null,
    'disablePast' => false,
    'disabledDates' => [],
    'required' => false,
])

@php
   $id = $id ?? 'calendario_semanal_' . md5($name . serialize($value));
   $today = now()->startOfDay();
   $configuredMin = $min ? \Carbon\Carbon::parse($min)->startOfDay() : null;
   $effectiveMin = $disablePast ? ($configuredMin && $configuredMin->gt($today) ? $configuredMin : $today) : $configuredMin;
   $initialDate = $value ? \Carbon\Carbon::parse($value)->startOfDay() : $today->copy();

   if ($effectiveMin && $initialDate->lt($effectiveMin)) {
       $initialDate = $effectiveMin->copy();
   }

   $initialValue = $initialDate->translatedFormat('Y-m-d');
@endphp

<div
   id="{{ $id }}"
   data-week-calendar
   data-locale="{{ $locale }}"
   data-min="{{ $effectiveMin?->translatedFormat('Y-m-d') }}"
   data-max="{{ $max }}"
   data-disabled-dates='@json(array_values($disabledDates))'
   {{ $attributes->class('w-full min-w-0 max-w-full overflow-hidden') }}>
   <input
      type="hidden"
      name="{{ $name }}"
      value="{{ $initialValue }}"
      data-week-calendar-input
      @required($required)>

   @if ($label)
      <label for="{{ $id }}_selected" class="block text-sm font-medium text-foreground">{{ $label }}</label>
   @endif

   <h2 id="{{ $id }}_selected" class="{{ $label ? 'mt-2' : '' }} text-sm font-semibold text-foreground" data-week-calendar-title aria-live="polite"></h2>

   <div class="mt-2 p-1 flex min-w-0 max-w-full items-center gap-x-0.5 sm:gap-x-1 overflow-hidden bg-layer border border-layer-line rounded-xl">
      <button
         type="button"
         class="shrink-0 min-w-8 h-12 text-sm text-muted-foreground-1 rounded-lg hover:bg-muted-hover focus:outline-hidden focus:bg-muted-focus disabled:opacity-50 disabled:pointer-events-none"
         data-week-calendar-previous
         aria-label="Semana anterior">
         <svg class="shrink-0 size-5 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
         </svg>
      </button>

      <div class="min-w-0 flex-1 overflow-hidden" data-week-calendar-viewport>
         <div class="grid grid-cols-7 gap-0.5 sm:gap-1" data-week-calendar-days></div>
      </div>

      <button
         type="button"
         class="shrink-0 min-w-8 h-12 text-sm text-muted-foreground-1 rounded-lg hover:bg-muted-hover focus:outline-hidden focus:bg-muted-focus disabled:opacity-50 disabled:pointer-events-none"
         data-week-calendar-next
         aria-label="Semana siguiente">
         <svg class="shrink-0 size-5 mx-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="m9 18 6-6-6-6" />
         </svg>
      </button>
   </div>
</div>
