@props([
    'titulo' => null,
    'descripcion' => null,
    'extra_info' => false,
])

<header class="flex items-center justify-between">
   <div class="flex flex-col">
      <div class="flex flex-col gap-1">
         <span class="font-medium">{{ $titulo }}</span>
         <span class="font-normal text-xs text-gray-500">{{ $descripcion }}</span>
      </div>
      {{ $extra_info }}
   </div>

   <div class="cont">
      {{ $slot }}
   </div>
</header>
