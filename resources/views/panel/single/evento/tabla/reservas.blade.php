<x-table>
   <thead>
      <x-table.th class="font-medium">Cliente</x-table.th>
      <x-table.th class="font-medium">Validación</x-table.th>
      <x-table.th class="font-medium">Creación</x-table.th>
      <x-table.th class="font-medium"></x-table.th>
   </thead>
   <tbody class="divide-y">
      @forelse ($reservas as $reserva)
         <tr>
            <x-table.td class="font-medium">
               <div class="flex flex-col">
                  <span>{{ $reserva->cliente['nombre'] }} {{ $reserva->cliente['apellido'] }}</span>
                  <span class="font-normal text-sm text-gray-500">{{ number_format($reserva->pedido['precio'] * $reserva->pedido['cantidad'], 2, ',', '.') }} EUR</span>
               </div>
            </x-table.td>

            <x-table.td class="font-medium">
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

            <x-table.td class="font-medium">
               <span class="font-normal text-sm text-gray-500">{{ $reserva->created_at }} </span>
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button data-reserva="{{ $reserva->uuid }}" data-evento="{{ $reserva->evento->uuid }}" size="xs" slim variant="link">
                  Detalles
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay ninguna reserva registrada.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>

   <script type="module">
      $(document).on('click', 'button[data-reserva]', function() {
         ApiRequest.get('/api/v1/evento/' + this.dataset.evento + '/reserva/' + this.dataset.reserva, {
            key: 'detalle-reserva',
            trigger: this,
            success(res) {
               $('#modales').html(res.reserva);
               RezervaUI.initClipboard();
            },
         });
      });
   </script>
