@props([
    'title' => 'Panel',
    'icono' => null,
    'small' => true,
])

<section {{ $attributes->class('border-b flex items-center justify-between gap-3 sticky top-0 bg-base-100 h-16') }}>
   <div class="{{ $small ? 'mx-auto max-w-4xl' : 'mx-0' }} w-full flex items-center justify-between p-3">
      <div class="lg:pl-1 flex items-center gap-2 text-gray-500">
         @if (!empty($icono))
            <x-dynamic-component :component="$icono" class="size-6 bg-blue-500 p-1 text-white rounded-md" />
         @endif

         <h1 class="font-medium text-sm text-base-content">{{ $title }}</h1>
      </div>

      @if ($slot->isNotEmpty())
         <div class="flex items-center gap-2">
            {{ $slot }}
         </div>
      @endif
   </div>

</section>
