<x-table>
   <tbody class="divide-y">
      @forelse ($eventos as $evento)
         @php
            $icono = $evento->icono ? Storage::url($evento->icono) : '/media/logo/logo.png';
         @endphp

         <tr>
            <x-table.td class="font-medium">
               <div class="flex items-center gap-2.5">
                  {{-- ICONO --}}
                  <div class="relative w-10 h-10">
                     <img src="{{ $icono }}" class="absolute top-0 bottom-0 size-10 aspect-1/1 w-10 h-10 object-cover border rounded-lg" alt="">
                  </div>

                  {{-- INFO --}}
                  <div class="flex flex-col gap-0.5">
                     <div class="flex items-center gap-1">
                        <span>{{ $evento->nombre }}</span>
                     </div>

                     <span class="font-normal text-xs text-gray-500">{{ $evento->descripcion }}</span>
                  </div>
               </div>
            </x-table.td>

            <x-table.td class="font-medium">
               @switch($evento->estado)
                  @case(true)
                     <x-badge color="green">
                        Público
                     </x-badge>
                  @break

                  @case(false)
                     <x-badge color="red">
                        Inactivo
                     </x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>

            <x-table.td>{{ Carbon\Carbon::parse($evento->fecha)->format('d/m/Y H:i\h') }}</x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.evento', ['evento' => $evento->uuid])" size="xs" slim variant="link">
                  Entrar
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay ningun evento registrado.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
