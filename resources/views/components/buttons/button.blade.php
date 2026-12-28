@props([
    'type' => 'button',
    'variant' => 'solid',
    'color' => 'blue',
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
    'modal' => false,
    'slim' => false,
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

   $palette = [
       'primary' => 'blue', 'secondary' => 'gray', 'success' => 'teal',
       'danger' => 'red', 'warning' => 'amber', 'dark' => 'zinc', 'soft' => 'gray',
   ];
   $tone = $palette[$color] ?? $color;
   if (!in_array($tone, explode(' ', 'slate gray zinc neutral stone red orange amber yellow lime green emerald teal cyan sky blue indigo violet purple fuchsia pink rose'), true)) {
       $tone = 'blue';
   }

   // Las clases de color dinámicas se generan en resources/css/app.css.
   $style = match ($variant) {
       'link' => "text-{$tone}-700 hover:text-{$tone}-800 no-underline hover:no-underline",
       'soft' => "bg-{$tone}-100 text-{$tone}-800 hover:bg-{$tone}-200",
       'outline' => "border border-{$tone}-500 text-{$tone}-700 hover:bg-{$tone}-50",
       default => $color === 'neutral'
           ? 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-100'
           : "bg-{$tone}-600 text-white hover:bg-{$tone}-700",
   };

   $dimensions = $sizes[$size] ?? $sizes['md'];
   if ($variant === 'link' && $slim && !$iconOnly) {
       $dimensions = $size === '2xs' ? 'p-0 text-xs' : 'p-0 text-sm';
   }

   $attributes = $attributes->class([
       'inline-flex shrink-0 items-center justify-center gap-x-2 font-medium disabled:opacity-50 disabled:cursor-not-allowed transition-colors focus-visible:outline-2 focus-visible:outline-offset-2',
       $dimensions, $style,
       $pill ? 'rounded-full' : 'rounded-lg',
       'w-full' => $full,
       'pointer-events-none opacity-50' => $isDisabled,
       "ring-2 ring-offset-2 ring-{$tone}-500" => $active,
   ])->merge(['aria-busy' => $loading ? 'true' : null]);

   $isLink = $href !== null && !$modal;
   if ($isLink) {
       $attributes = $attributes->merge([
           'href' => $isDisabled ? null : $href,
           'target' => $target,
           'rel' => $rel,
           'aria-disabled' => $isDisabled ? 'true' : null,
           'tabindex' => $isDisabled ? '-1' : null,
       ]);
   } else {
       $attributes = $attributes->merge([
           'type' => $modal ? 'button' : $buttonType,
           'disabled' => $isDisabled,
           'command' => $modal ? 'show-modal' : null,
           'commandfor' => $modal ?: null,
       ]);
   }
@endphp

@if ($isLink)
   <a {{ $attributes }}>
@else
   <button {{ $attributes }}>
@endif
   @if ($loading)
      <span class="size-4 animate-spin rounded-full border-2 border-current border-t-transparent" aria-hidden="true"></span>
   @else
      {{ $leading ?? '' }}
   @endif
   {{ $slot }}
   @unless ($loading)
      {{ $trailing ?? '' }}
   @endunless
@if ($isLink)
   </a>
@else
   </button>
@endif
