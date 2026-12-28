<x-table>
   <thead>
      <x-table.th>Nombre</x-table.th>
      <x-table.th>Categoría</x-table.th>
      <x-table.th>Ciudad</x-table.th>
      <x-table.th></x-table.th>
   </thead>
   <tbody class="divide-y">
      @forelse (Auth::user()->negocios as $negocio)
         @php
            $icono = $negocio->icono ? Storage::url($negocio->icono) : '/media/logo/logo.png';
         @endphp

         <tr>
            <x-table.td class="font-medium">
               <div class="flex items-center gap-2.5">
                  {{-- ICONO --}}
                  <div class="relative w-10 h-10">
                     <img src="{{ $icono }}" class="absolute top-0 bottom-0 size-10 border rounded-lg" alt="">
                  </div>

                  {{-- INFO --}}
                  <div class="flex flex-col gap-0.5">
                     <div class="flex items-center gap-1">
                        <span>{{ $negocio->nombre }}</span> <x-heroicon-s-check-badge class="size-5 text-blue-500 top-0 right-0 z-10" />
                     </div>

                     <span class="font-normal text-xs text-gray-500">{{ $negocio->direccion }}</span>
                  </div>
               </div>
            </x-table.td>

            <x-table.td>{{ ucfirst($negocio->categoria) }}</x-table.td>

            <x-table.td>{{ ucfirst($negocio->ciudad) }}</x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.negocio', ['negocio' => $negocio->uuid])" size="xs" slim variant="link">
                  Entrar
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay ningun negocio registrado.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
