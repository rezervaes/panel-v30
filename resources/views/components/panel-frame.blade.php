@props([
    'size' => 'md',
    'title' => null,
    'full' => false,
])

@php
   $sizes = ['sm' => 'max-w-2xl', 'md' => 'max-w-4xl', 'lg' => 'max-w-6xl', 'full' => 'max-w-none'];
   $contentWidth = $sizes[$size] ?? $sizes['md'];
@endphp

<main class="flex h-full min-h-0 min-w-0 flex-col px-2 pb-2 pt-16 lg:py-2 lg:pl-64">
   <section class="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden rounded-xl bg-base-100 text-base-content ring-1 ring-inset ring-base-content/5">
      @if (filled($title))
         <header class="flex h-14 shrink-0 items-center border-b border-base-300/70 px-4 sm:px-5">
            <h1 class="truncate text-sm font-semibold">{{ ucfirst($title) }}</h1>
         </header>
      @endif

      <div class="h-full flex flex-col">
         {{ $slot }}
      </div>
   </section>
</main>
