@props([
    'type' => 'button',
    'variant' => 'solid',
    'color' => 'blue',
    'size' => null,
    'href' => null,
    'target' => null,
    'rel' => null,
    'disabled' => false,
    'loading' => false,
    'full' => false,
    'pill' => false,
    'iconOnly' => false,
    'active' => false,
    'slim' => false,
])

@aware(['size' => 'md'])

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
           '2xs' => $slim ? 'p-0 text-xs' : 'px-1 py-1 text-xs',
           'xs' => $slim ? 'p-0 text-sm' : 'px-2.5 py-1.5 text-sm',
           'sm' => $slim ? 'p-0 text-sm' : 'px-3 py-2 text-sm',
           'md' => $slim ? 'p-0 text-sm' : 'px-4 py-3 text-sm',
           'lg' => $slim ? 'p-0 text-sm' : 'p-4 sm:p-5 text-sm',
       ];

   $styles = [
       'solid' => [
           'primary' => 'border-primary bg-primary text-primary-content hover:bg-primary/90 focus:bg-primary/90',
           'secondary' => 'border-secondary bg-secondary text-secondary-content hover:bg-secondary/90 focus:bg-secondary/90',
           'success' => 'border-transparent bg-success text-success-content hover:bg-success/80 focus:bg-success/80',
           'danger' => 'border-transparent bg-error text-error-content hover:bg-error/80 focus:bg-error/80',
           'warning' => 'border-transparent bg-warning text-warning-content hover:bg-warning/80 focus:bg-warning/80',
           'dark' => 'border-base-300 bg-base-500 text-base-content hover:bg-base-500 focus:bg-base-500',
       ],
       'outline' => [
           'primary' => 'border-primary text-primary hover:border-primary hover:text-primary focus:border-primary focus:text-primary',
           'secondary' => 'border-base-500 text-base-content/60 hover:border-base-500 hover:text-base-content focus:border-base-500 focus:text-base-content',
           'success' => 'border-success text-success hover:border-success hover:text-success focus:border-success focus:text-success',
           'danger' => 'border-error text-error hover:border-error hover:text-error focus:border-error focus:text-error',
           'warning' => 'border-warning text-warning hover:border-warning hover:text-warning focus:border-warning focus:text-warning',
           'dark' => 'border-base-500 text-base-content hover:border-primary hover:text-primary focus:border-primary focus:text-primary',
       ],
       'ghost' => [
           'primary' => 'border-transparent text-primary hover:bg-primary/10 hover:text-primary focus:bg-primary/10 focus:text-primary',
           'secondary' => 'border-transparent text-base-content/60 hover:bg-base-200 focus:bg-base-200',
           'success' => 'border-transparent text-success hover:bg-success/10 hover:text-success focus:bg-success/10',
           'danger' => 'border-transparent text-error hover:bg-error/10 hover:text-error focus:bg-error/10',
           'warning' => 'border-transparent text-warning hover:bg-warning/10 hover:text-warning focus:bg-warning/10',
           'dark' => 'border-transparent text-base-content hover:bg-base-200 focus:bg-base-200',
       ],
       'soft' => [
           'primary' => 'border-transparent bg-primary/10 text-primary hover:bg-primary/20 focus:bg-primary/20',
           'secondary' => 'border-transparent bg-base-200 text-base-content hover:bg-base-200 focus:bg-base-200',
           'success' => 'border-transparent bg-success/10 text-success hover:bg-success/20 focus:bg-success/20',
           'danger' => 'border-transparent bg-error/10 text-error hover:bg-error/20 focus:bg-error/20',
           'warning' => 'border-transparent bg-warning/10 text-warning hover:bg-warning/20 focus:bg-warning/20',
           'dark' => 'border-transparent bg-base-500 text-base-content hover:bg-base-500 focus:bg-base-500',
       ],
       'white' => [
           'primary' => 'border-base-300 bg-base-100 text-base-content shadow-2xs hover:bg-base-200 focus:bg-base-200',
       ],
       'link' => [
           'primary' => 'border-transparent text-primary hover:text-primary focus:text-primary',
           'secondary' => 'border-transparent text-base-content/60 hover:text-base-content focus:text-base-content',
           'success' => 'border-transparent text-success hover:text-success focus:text-success',
           'danger' => 'border-transparent text-error hover:text-error focus:text-error',
           'warning' => 'border-transparent text-warning hover:text-warning focus:text-warning',
           'dark' => 'border-transparent text-base-content hover:text-base-content/60 focus:text-base-content/60',
       ],
   ];
   
   $solidPaletteStyles = [
       'soft' => 'border-base-400 bg-base-200/80 text-base-content/80 hover:bg-base-300/60 focus:bg-base-300',
       'neutral' => 'border-base-400 bg-base-100 text-base-content/80 border hover:bg-base-200/60 focus:bg-base-300',
       'slate' => 'border-transparent bg-base-500 text-base-content hover:bg-base-500 focus:bg-base-500',
       'gray' => 'border-transparent bg-base-500 text-base-content hover:bg-base-500 focus:bg-base-500',
       'zinc' => 'border-transparent bg-base-500 text-base-content hover:bg-base-500 focus:bg-base-500',
       'stone' => 'border-transparent bg-base-500 text-base-content hover:bg-base-500 focus:bg-base-500',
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
       'black' => 'border-transparent bg-black/80 text-white hover:bg-gray-900 focus:bg-gray-600',
       'indigo' => 'border-transparent bg-indigo-500 text-white hover:bg-indigo-600 focus:bg-indigo-600',
       'violet' => 'border-transparent bg-violet-500 text-white hover:bg-violet-600 focus:bg-violet-600',
       'purple' => 'border-transparent bg-purple-500 text-white hover:bg-purple-600 focus:bg-purple-600',
       'fuchsia' => 'border-transparent bg-fuchsia-500 text-white hover:bg-fuchsia-600 focus:bg-fuchsia-600',
       'pink' => 'border-transparent bg-pink-500 text-white hover:bg-pink-600 focus:bg-pink-600',
       'rose' => 'border-transparent bg-rose-500 text-white hover:bg-rose-600 focus:bg-rose-600',
   ];

   $activeRingStyles = [
       'slate' => 'ring-base-400',
       'gray' => 'ring-base-400',
       'zinc' => 'ring-base-400',
       'neutral' => 'ring-base-400',
       'stone' => 'ring-base-400',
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
   $activeStyles = $active ? 'ring-2 ring-offset-2 ring-offset-base-100 ' . ($activeRingStyles[$color] ?? 'ring-primary') : '';
   $classes = implode(' ', [
       'inline-flex shrink-0 items-center justify-center gap-x-2 border font-medium focus:outline-hidden disabled:pointer-events-none disabled:opacity-50',
       $sizes[$size] ?? $sizes['md'],
       $slim ? 'p-0!important' : '',
       $pill ? 'rounded-full' : 'rounded-lg',
       $full ? 'w-full' : '',
       $activeStyles,
       $colorStyles,
   ]);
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
