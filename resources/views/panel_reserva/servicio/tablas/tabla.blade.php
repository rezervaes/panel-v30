<x-table class="border bg-base-100">
   <tbody class="divide-y">
      <tr>
         <x-table.td class="py-3 font-medium">Cliente</x-table.td>
         <x-table.td class="py-3 font-medium">{{ $reserva->cliente['nombre'] }} {{ $reserva->cliente['apellido'] }}</x-table.td>
      </tr>

      <tr>
         <x-table.td class="py-3 font-medium">Fecha de la reserva</x-table.td>
         <x-table.td class="font-medium">{{ Carbon\Carbon::parse($reserva->inicio)->translatedFormat('l d F, H:i\h') }}</x-table.td>
      </tr>

      <tr>
         <x-table.td class="py-3 font-medium">Estado</x-table.td>
         <x-table.td>
            @switch($reserva->estado)
               @case('pendiente')
                  <x-badge color="yellow">Pendiente</x-badge>
               @break

               @case('confirmado')
                  <x-badge color="green">Confirmado</x-badge>
               @break

               @case('cancelado')
                  <x-badge color="red">Cancelado</x-badge>
               @break

               @case('terminado')
                  <x-badge color="gray">Terminado</x-badge>
               @break

               @default
            @endswitch
         </x-table.td>
      </tr>

      <tr>
         <x-table.td class="py-3 font-medium">Servicio</x-table.td>
         <x-table.td class="font-medium">{{ $reserva->servicio['nombre'] }}</x-table.td>
      </tr>

   </tbody>
</x-table>
