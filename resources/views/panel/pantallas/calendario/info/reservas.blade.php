@forelse ($reservas as $reserva)
   <tr>
      <x-table.td class="font-medium">
         <div class="flex items-center gap-2.5">

            {{-- INFO --}}
            <div class="flex flex-col gap-1">
               <div class="flex items-center gap-1">
                  <x-badge color="gray">
                     {{ Carbon\Carbon::parse($reserva->inicio)->format('H:i\h') }}
                  </x-badge>

                  <div class="table-cell lg:hidden">
                     @switch($reserva->estado)
                        @case('pendiente')
                           <x-badge color="yellow">
                              Pendiente
                           </x-badge>
                        @break

                        @case('confirmado')
                           <x-badge color="green">
                              Confirmado
                           </x-badge>
                        @break

                        @case('cancelado')
                           <x-badge color="red">
                              Cancelado
                           </x-badge>
                        @break

                        @case('terminado')
                           <x-badge color="gray">
                              Terminado
                           </x-badge>
                        @break

                        @default
                     @endswitch
                  </div>
               </div>

               <div class="table-cell lg:hidden">
                  <span class="font-normal">{{ ucfirst($reserva->servicio[0]['nombre']) }}</span>
               </div>

               <div class="flex items-center gap-1 text-md">
                  <span>{{ $reserva->cliente['nombre'] }}</span> <span>{{ $reserva->cliente['apellido'] }}</span>
               </div>

            </div>
         </div>
      </x-table.td>

      <x-table.td class="hidden lg:table-cell">{{ ucfirst($reserva->servicio[0]['nombre']) }}</x-table.td>

      <x-table.td class="hidden lg:table-cell">
         @switch($reserva->estado)
            @case('pendiente')
               <x-badge color="yellow">
                  Pendiente
               </x-badge>
            @break

            @case('confirmado')
               <x-badge color="green">
                  Confirmado
               </x-badge>
            @break

            @case('cancelado')
               <x-badge color="red">
                  Cancelado
               </x-badge>
            @break

            @case('terminado')
               <x-badge color="gray">
                  Terminado
               </x-badge>
            @break

            @default
         @endswitch
      </x-table.td>

      <x-table.td class="text-end">
         <x-buttons.button data-reserva="{{ $reserva->uuid }}" size="xs" slim variant="link">
            Detalles
         </x-buttons.button>
      </x-table.td>
   </tr>
   @empty
      <tr>
         <x-table.td class="px-5 py-3 font-medium">No hay ninguna reserva registrada.</x-table.td>
      </tr>
   @endforelse
