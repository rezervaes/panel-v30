@props (['name', 'id' => null, 'label' => 'Ninguno', 'options' => [], 'value' => null, 'limit' => 4, 'required' => false, 'disabled' => false, 'allowNew' => false, 'newValue' => '__new__', 'newLabel' => null, 'helper' => null, 'error' => null])

@php
   $id = $id ?? 'payer-' . \Illuminate\Support\Str::uuid();
   $items = collect($options)->map(fn($option) => is_string($option) ? ['value' => $option, 'label' => $option] : (array) $option)->values();
   $limit = max(1, (int) $limit);
   $errorMessage = $error ?? (isset($errors) ? $errors->first(str_replace(['[', ']'], ['.', ''], $name)) : null);
@endphp

<fieldset {{ $attributes->class('w-full min-w-0') }} data-payer-picker data-form-field="{{ $name }}" @disabled ($disabled)>
  <legend class="text-sm font-medium text-foreground">{{ $label }}</legend>
  @if ($items->count() > $limit)
    <button type="button" class="mt-1 text-xs text-muted-foreground-1 hover:text-foreground" data-payer-toggle aria-expanded="false" aria-controls="{{ $id }}-search">
      <span data-payer-open>{{ $items->count() }} guardados · Buscar</span>
      <span data-payer-close hidden>Ocultar búsqueda</span>
    </button>
    <div id="{{ $id }}-search" class="mt-2" data-payer-search-panel hidden>
      <label for="{{ $id }}-query" class="sr-only">Buscar {{ $label }}</label>
      <input id="{{ $id }}-query" type="search" data-payer-search placeholder="Buscar por nombre…" class="w-full rounded-lg border border-layer-line bg-layer px-3 py-2 text-sm text-foreground" />
    </div>
  @endif

  <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-2" data-payer-options>
    @foreach ($items as $option)
      @php
            $selected = $value !== null && (string) $value === (string) $option['value'];
            $recent = $loop->index < $limit;
         @endphp
      <label
        for="{{ $id }}-{{ $loop->index }}"
        data-payer-option
        data-payer-label="{{ $option['label'] }}"
        data-payer-recent="{{ $recent ? 'true' : 'false' }}"
        @if (!$recent && !$selected) hidden @endif
        class="min-w-0 p-4 min-h-25 flex flex-col justify-center items-center gap-y-1.5 bg-transparent border border-layer-line rounded-xl cursor-pointer hover:border-primary-hover/30 has-checked:bg-primary has-checked:text-white has-checked:font-medium has-checked:border-primary/20 has-focus-visible:ring-2 has-focus-visible:ring-primary has-disabled:opacity-50 has-disabled:cursor-not-allowed duration-200"
      >
        <input id="{{ $id }}-{{ $loop->index }}" type="radio" name="{{ $name }}" value="{{ $option['value'] }}" class="peer sr-only" data-form-control @checked ($selected) @required ($required) @disabled ($option['disabled'] ?? false) @if ($errorMessage) aria-invalid="true" @endif aria-describedby="{{ $id }}-error {{ $id }}-help" />
        @if (!empty($option['image']))
          <img src="{{ $option['image'] }}" alt="" class="size-6 object-contain" loading="lazy" />
        @elseif (!empty($option['icon']))
          <x-dynamic-component :component="$option['icon']" class="size-6" aria-hidden="true" />
        @elseif (!empty($option['emoji']))
          <span class="text-[40px] rounded-xl p-2"> {{ $option['emoji'] }} </span>
        @endif
        <span class="w-full truncate text-center" title="{{ $option['label'] }}">{{ ucfirst($option['label']) }}</span>
      </label>
    @endforeach
    @if ($allowNew)
      <label for="{{ $id }}-new" class="min-w-0 p-2 flex flex-col justify-center items-center gap-y-1.5 border border-dashed border-layer-line rounded-xl cursor-pointer has-checked:text-primary-foreground has-focus-visible:ring-2 has-focus-visible:ring-primary">
        <input id="{{ $id }}-new" type="radio" name="{{ $name }}" value="{{ $newValue }}" class="sr-only" data-form-control @checked ($value !== null && (string) $value === (string) $newValue) @required ($required) />
        <span class="text-xl" aria-hidden="true">+</span>
        <span class="text-xs">{{ $newLabel }}</span>
      </label>
    @endif
  </div>
  <p data-payer-empty hidden class="mt-2 text-sm text-muted-foreground-1">No se encontraron resultados.</p>
  <p id="{{ $id }}-error" data-form-error aria-hidden="{{ $errorMessage ? 'false' : 'true' }}" @class (['mt-2 text-sm text-destructive', 'hidden' => !$errorMessage])>{{ $errorMessage }}</p>
  <p id="{{ $id }}-help" class="mt-2 text-sm text-muted-foreground-1">{{ $helper }}</p>
</fieldset>
