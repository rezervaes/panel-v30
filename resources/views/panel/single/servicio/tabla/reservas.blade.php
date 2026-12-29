<x-table>
   <thead>
      <x-table.th>Cliente</x-table.th>
      <x-table.th>Fecha</x-table.th>
      <x-table.th>Estado</x-table.th>
      <x-table.th></x-table.th>
   </thead>
   <tbody class="divide-y">
      @forelse ($servicio->reservas()->orderBy('id')->get() as $reserva)
         <tr>
            <x-table.td class="px-5 py-5 font-medium">{{ $reserva->cliente['nombre'] }} {{ $reserva->cliente['apellido'] }}</x-table.td>

            <x-table.td class="px-5 py-5 font-medium">{{ Carbon\Carbon::parse($reserva->inicio)->translatedFormat('l d F, H:i\h') }}</x-table.td>

            <x-table.td>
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
               <x-buttons.button data-get data-reserva="{{ $reserva->uuid }}" size="xs" slim color="blue" variant="link">
                  Editar
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-5 font-medium">No hay ningun reserva registrado.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
