@props([
    'titulo' => false,
    'descripcion' => false,
    'color' => null,
])

@php
   $colores = [
       'amarillo' => 'bg-yellow-500/15',
       'rojo' => 'bg-red-500/15',
       'azul' => 'bg-blue-500/15',
   ];
@endphp

<section class="border rounded-lg overflow-hidden">
   <div class="@if ($color) {{ $colores[$color] }} @else bg-gray-50/70 @endif lg:px-4 lg:py-4 px-3 py-3 flex justify-between items-center border-b">

      {{-- Sección --}}
      <div class="flex-1 flex flex-col gap-1">
         <span class="font-medium text-[15px]">
            {{ $titulo }}
         </span>

         <span class="font-normal text-xs text-gray-500">
            {{ $descripcion }}
         </span>
      </div>

      {{-- Botones --}}
      <div class="caja">
         {{ $botones ?? '' }}
      </div>
   </div>

   {{ $slot }}
</section>
