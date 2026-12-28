@props([
    'color' => 'teal',
    'icon' => null,
    'indicator' => true,
    'size' => 'md',
])

@php
   $colors = [
       'teal' => 'bg-teal-100 text-teal-800 dark:bg-teal-500/10 dark:text-teal-500',
       'gray' => 'bg-gray-100 text-gray-800 dark:bg-gray-500/10 dark:text-gray-500',
       'green' => 'bg-green-100 text-green-800 dark:bg-green-500/10 dark:text-green-500',
       'yellow' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/10 dark:text-yellow-500',
       'blue' => 'bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-500',
       'red' => 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-500',
       'amber' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/10 dark:text-amber-500',
       'purple' => 'bg-purple-100 text-purple-800 dark:bg-purple-500/10 dark:text-purple-500',
       'neutral' => 'bg-base-200 text-base-content',
       'primary' => 'bg-primary/10 text-primary',
       'success' => 'bg-success/10 text-success',
       'warning' => 'bg-warning/10 text-warning',
       'danger' => 'bg-error/10 text-error',
   ];
   $sizes = [
       'sm' => ['badge' => 'gap-x-1 py-0.5 px-1.5 text-xs', 'icon' => 'size-3', 'indicator' => 'w-1 h-2.5'],
       'md' => ['badge' => 'gap-x-1.5 py-0.5 px-2 text-[13px]', 'icon' => 'size-3.5', 'indicator' => 'w-1 h-3'],
       'lg' => ['badge' => 'gap-x-2 py-1 px-2.5 text-sm', 'icon' => 'size-4', 'indicator' => 'w-1 h-3.5'],
   ];
   $sizing = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-md font-medium', $colors[$color] ?? $colors['teal'], $sizing['badge']]) }}>
   @if ($icon)
      <x-dynamic-component :component="$icon" class="{{ $sizing['icon'] }} shrink-0" aria-hidden="true" />
   @elseif ($indicator)
      <span class="{{ $sizing['indicator'] }} shrink-0 rounded-full bg-current" aria-hidden="true"></span>
   @endif
   <span>{{ $slot }}</span>
</span>
