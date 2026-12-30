<x-drawers.drawer abrir anchura="md" description="Información sobre la reserva" id="modal_info_reserva" title="Información de la reserva">

   <x-table class="border">
      <tbody class="divide-y">
         <tr>
            <x-table.td class="font-medium">
               <span>Cliente</span>
            </x-table.td>
            <x-table.td class="text-end font-normal">
               <span>{{ $reserva->cliente['nombre'] }} {{ $reserva->cliente['apellido'] }}</span>
            </x-table.td>
         </tr>
         <tr>
            <x-table.td class="font-medium">
               <span>Cantidad</span>
            </x-table.td>
            <x-table.td class="text-end font-normal">
               <span>{{ $reserva->pedido['cantidad'] }}</span>
            </x-table.td>
         </tr>
         <tr>
            <x-table.td class="font-medium">
               <span>Entrada</span>
            </x-table.td>
            <x-table.td class="text-end font-normal">
               <span>{{ $reserva->pedido['entrada'] }}</span>
            </x-table.td>
         </tr>
         <tr>
            <x-table.td class="font-medium">
               <span>Validado</span>
            </x-table.td>
            <x-table.td class="text-end font-normal">
               @switch($reserva->validado)
                  @case(true)
                     <x-badge color="green">
                        Validada
                     </x-badge>
                  @break

                  @case(false)
                     <x-badge color="red">
                        No validada
                     </x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>
         </tr>
         <tr>
            <x-table.td class="font-medium">
               <span>Emisión</span>
            </x-table.td>
            <x-table.td class="text-end font-normal">
               <span>{{ $reserva->created_at }}</span>
            </x-table.td>
         </tr>
      </tbody>
   </x-table>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_info_reserva" size="sm" type="button">
         Cancelar
      </x-buttons.button>
   @endslot
</x-drawers.drawer>
