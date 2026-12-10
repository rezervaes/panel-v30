@props([
    'type' => 'button',
    'variant' => 'solid',
    'color' => 'primary',
    'size' => 'md',
    'href' => null,
    'target' => null,
    'rel' => null,
    'disabled' => false,
    'loading' => false,
    'full' => false,
    'pill' => false,
    'iconOnly' => false,
    'active' => false,
])

@php
   $buttonType = in_array($type, ['button', 'submit', 'reset'], true) ? $type : 'button';
   $isDisabled = $disabled || $loading;

   $sizes = $iconOnly
       ? [
           '2xs' => 'size-6 text-xs',
           'xs' => 'size-7 text-xs',
           'sm' => 'size-7 text-xs',
           'md' => 'size-10 text-sm',
           'lg' => 'size-12 text-base',
       ]
       : [
           '2xs' => 'px-2 py-1 text-xs',
           'xs' => 'px-2.5 py-1.5 text-sm',
           'sm' => 'px-3 py-2 text-sm',
           'md' => 'px-4 py-3 text-sm',
           'lg' => 'p-4 sm:p-5 text-sm',
       ];

   $styles = [
       'solid' => [
           'primary' => 'border-primary-line bg-primary text-primary-foreground hover:bg-primary-hover focus:bg-primary-focus',
           'secondary' => 'border-secondary-line bg-secondary text-secondary-foreground hover:bg-secondary-hover focus:bg-secondary-hover',
           'success' => 'border-transparent bg-teal-500 text-white hover:bg-teal-600 focus:bg-teal-600',
           'danger' => 'border-transparent bg-red-500 text-white hover:bg-red-600 focus:bg-red-600',
           'warning' => 'border-transparent bg-yellow-500 text-white hover:bg-yellow-600 focus:bg-yellow-600',
           'dark' => 'border-surface-line bg-surface-4 text-foreground-inverse hover:bg-surface-5 focus:bg-surface-5',
       ],
       'outline' => [
           'primary' => 'border-primary text-primary hover:border-primary-hover hover:text-primary-hover focus:border-primary-focus focus:text-primary-focus',
           'secondary' => 'border-line-5 text-muted-foreground-1 hover:border-line-8 hover:text-foreground focus:border-line-8 focus:text-foreground',
           'success' => 'border-teal-500 text-teal-500 hover:border-teal-400 hover:text-teal-400 focus:border-teal-400 focus:text-teal-400',
           'danger' => 'border-red-500 text-red-500 hover:border-red-400 hover:text-red-400 focus:border-red-400 focus:text-red-400',
           'warning' => 'border-yellow-500 text-yellow-500 hover:border-yellow-400 hover:text-yellow-400 focus:border-yellow-400 focus:text-yellow-400',
           'dark' => 'border-line-8 text-foreground hover:border-primary-hover hover:text-primary-hover focus:border-primary-focus focus:text-primary-focus',
       ],
       'ghost' => [
           'primary' => 'border-transparent text-primary hover:bg-primary-100 hover:text-primary-800 focus:bg-primary-100 focus:text-primary-800',
           'secondary' => 'border-transparent text-muted-foreground-1 hover:bg-muted-hover focus:bg-muted-focus',
           'success' => 'border-transparent text-teal-500 hover:bg-teal-100 hover:text-teal-800 focus:bg-teal-100',
           'danger' => 'border-transparent text-red-500 hover:bg-red-100 hover:text-red-800 focus:bg-red-100',
           'warning' => 'border-transparent text-yellow-500 hover:bg-yellow-100 hover:text-yellow-800 focus:bg-yellow-100',
           'dark' => 'border-transparent text-foreground hover:bg-muted-hover focus:bg-muted-focus',
       ],
       'soft' => [
           'primary' => 'border-transparent bg-primary-100 text-primary-800 hover:bg-primary-200 focus:bg-primary-200',
           'secondary' => 'border-transparent bg-surface text-surface-foreground hover:bg-surface-hover focus:bg-surface-focus',
           'success' => 'border-transparent bg-teal-100 text-teal-800 hover:bg-teal-200 focus:bg-teal-200',
           'danger' => 'border-transparent bg-red-100 text-red-800 hover:bg-red-200 focus:bg-red-200',
           'warning' => 'border-transparent bg-yellow-100 text-yellow-800 hover:bg-yellow-200 focus:bg-yellow-200',
           'dark' => 'border-transparent bg-surface-3 text-foreground hover:bg-surface-4 focus:bg-surface-4',
       ],
       'white' => [
           'primary' => 'border-layer-line bg-layer text-layer-foreground shadow-2xs hover:bg-layer-hover focus:bg-layer-focus',
       ],
       'link' => [
           'primary' => 'border-transparent text-primary hover:text-primary-hover focus:text-primary-focus',
           'secondary' => 'border-transparent text-muted-foreground-1 hover:text-foreground focus:text-foreground',
           'success' => 'border-transparent text-teal-500 hover:text-teal-600 focus:text-teal-600',
           'danger' => 'border-transparent text-red-500 hover:text-red-600 focus:text-red-600',
           'warning' => 'border-transparent text-yellow-500 hover:text-yellow-600 focus:text-yellow-600',
           'dark' => 'border-transparent text-foreground hover:text-muted-foreground-1 focus:text-muted-foreground-1',
       ],
   ];

   /*
    * Tailwind cannot compile interpolated classes such as bg-{$color}-500.
    * Keeping the palette explicit makes color="red" and color="blue"
    * available in production builds as well as during development.
    */
   $solidPaletteStyles = [
       'soft' => 'border-gray-300 bg-gray-100/80 text-gray-700 hover:bg-gray-200/60 focus:bg-gray-200',
       'neutral' => 'border-gray-300 bg-gray-0 text-gray-700 border hover:bg-gray-100/60 focus:bg-gray-200',
       'slate' => 'border-transparent bg-slate-500 text-white hover:bg-slate-600 focus:bg-slate-600',
       'gray' => 'border-transparent bg-gray-500 text-white hover:bg-gray-600 focus:bg-gray-600',
       'zinc' => 'border-transparent bg-zinc-500 text-white hover:bg-zinc-600 focus:bg-zinc-600',
       'stone' => 'border-transparent bg-stone-500 text-white hover:bg-stone-600 focus:bg-stone-600',
       'red' => 'border-transparent bg-red-500 text-white hover:bg-red-600 focus:bg-red-600',
       'orange' => 'border-transparent bg-orange-500 text-white hover:bg-orange-600 focus:bg-orange-600',
       'amber' => 'border-transparent bg-amber-500 text-white hover:bg-amber-600 focus:bg-amber-600',
       'yellow' => 'border-transparent bg-yellow-500 text-white hover:bg-yellow-600 focus:bg-yellow-600',
       'lime' => 'border-transparent bg-lime-500 text-white hover:bg-lime-600 focus:bg-lime-600',
       'green' => 'border-transparent bg-green-500 text-white hover:bg-green-600 focus:bg-green-600',
       'emerald' => 'border-transparent bg-emerald-500 text-white hover:bg-emerald-600 focus:bg-emerald-600',
       'teal' => 'border-transparent bg-teal-500 text-white hover:bg-teal-600 focus:bg-teal-600',
       'cyan' => 'border-transparent bg-cyan-500 text-white hover:bg-cyan-600 focus:bg-cyan-600',
       'sky' => 'border-transparent bg-sky-500 text-white hover:bg-sky-600 focus:bg-sky-600',
       'blue' => 'border-transparent bg-blue-500 text-white hover:bg-blue-600 focus:bg-blue-600',
       'indigo' => 'border-transparent bg-indigo-500 text-white hover:bg-indigo-600 focus:bg-indigo-600',
       'violet' => 'border-transparent bg-violet-500 text-white hover:bg-violet-600 focus:bg-violet-600',
       'purple' => 'border-transparent bg-purple-500 text-white hover:bg-purple-600 focus:bg-purple-600',
       'fuchsia' => 'border-transparent bg-fuchsia-500 text-white hover:bg-fuchsia-600 focus:bg-fuchsia-600',
       'pink' => 'border-transparent bg-pink-500 text-white hover:bg-pink-600 focus:bg-pink-600',
       'rose' => 'border-transparent bg-rose-500 text-white hover:bg-rose-600 focus:bg-rose-600',
   ];

   $activeRingStyles = [
       'slate' => 'ring-slate-500',
       'gray' => 'ring-gray-500',
       'zinc' => 'ring-zinc-500',
       'neutral' => 'ring-neutral-500',
       'stone' => 'ring-stone-500',
       'red' => 'ring-red-500',
       'orange' => 'ring-orange-500',
       'amber' => 'ring-amber-500',
       'yellow' => 'ring-yellow-500',
       'lime' => 'ring-lime-500',
       'green' => 'ring-green-500',
       'emerald' => 'ring-emerald-500',
       'teal' => 'ring-teal-500',
       'cyan' => 'ring-cyan-500',
       'sky' => 'ring-sky-500',
       'blue' => 'ring-blue-500',
       'indigo' => 'ring-indigo-500',
       'violet' => 'ring-violet-500',
       'purple' => 'ring-purple-500',
       'fuchsia' => 'ring-fuchsia-500',
       'pink' => 'ring-pink-500',
       'rose' => 'ring-rose-500',
   ];

   $variantStyles = $styles[$variant] ?? $styles['solid'];
   $colorStyles = $variant === 'solid' && isset($solidPaletteStyles[$color]) ? $solidPaletteStyles[$color] : $variantStyles[$color] ?? ($variantStyles['primary'] ?? reset($variantStyles));
   $activeStyles = $active ? 'ring-2 ring-offset-2 ' . ($activeRingStyles[$color] ?? 'ring-primary') : '';
   $classes = implode(' ', ['inline-flex shrink-0 items-center justify-center gap-x-2 border font-medium focus:outline-hidden disabled:pointer-events-none disabled:opacity-50', $sizes[$size] ?? $sizes['md'], $pill ? 'rounded-full' : 'rounded-lg', $full ? 'w-full' : '', $activeStyles, $colorStyles]);
@endphp

@if ($href)
   <a
      href="{{ $isDisabled ? '#' : $href }}"
      @if ($target) target="{{ $target }}" @endif
      @if ($rel) rel="{{ $rel }}" @endif
      @if ($isDisabled) aria-disabled="true" tabindex="-1" @endif
      @if ($loading) aria-busy="true" @endif
      {{ $attributes->class([$classes, 'pointer-events-none opacity-50' => $isDisabled]) }}>
      @if ($loading)
         <span class="size-4 animate-spin rounded-full border-2 border-current border-t-transparent" aria-hidden="true"></span>
      @elseif (isset($leading))
         {{ $leading }}
      @endif
      {{ $slot }}
      @if (isset($trailing) && !$loading)
         {{ $trailing }}
      @endif
   </a>
@else
   <button
      type="{{ $buttonType }}"
      @disabled($isDisabled)
      @if ($loading) aria-busy="true" @endif
      {{ $attributes->class($classes) }}>
      @if ($loading)
         <span class="size-4 animate-spin rounded-full border-2 border-current border-t-transparent" aria-hidden="true"></span>
      @elseif (isset($leading))
         {{ $leading }}
      @endif
      {{ $slot }}
      @if (isset($trailing) && !$loading)
         {{ $trailing }}
      @endif
   </button>
@endif
