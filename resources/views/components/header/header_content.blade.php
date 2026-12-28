@props([
    'titulo' => null ?? 'Panel',
    'extra_info' => false,
])

<header class="flex items-center justify-between">
   <div class="flex flex-col">
      <span class="font-medium">{{ $titulo }}</span>
      {{ $extra_info }}
   </div>

   <div class="cont">
      {{ $slot }}
   </div>
</header>
