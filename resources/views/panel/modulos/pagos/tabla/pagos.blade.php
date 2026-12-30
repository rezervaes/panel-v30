<x-table>
   <thead>
      <x-table.th>Cliente</x-table.th>
      <x-table.th>Monto solicitado</x-table.th>
      <x-table.th>Estado</x-table.th>
      <x-table.th>Fecha emisión</x-table.th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocios->pluck('pagos')->flatten() as $pago)
         <tr>
            <x-table.td class="font-medium">
               <div class="flex items-center gap-2.5">
                  {{-- INFO --}}
                  <div class="flex flex-col gap-0.5">
                     <div class="flex items-center gap-1">
                        <span>{{ $pago->cliente['nombre'] }} {{ $pago->cliente['apellido'] }}</span>
                     </div>

                     <span class="font-normal text-xs text-gray-500">{{ $pago->referencia }}</span>
                  </div>
               </div>
            </x-table.td>

            <x-table.td>{{ number_format($pago->monto, 2, ',', '.') }} EUR</x-table.td>

            <x-table.td>
               @switch($pago->estado)
                  @case('pendiente')
                     <x-badge color="yellow">Pendiente</x-badge>
                  @break

                  @case('fallido')
                     <x-badge color="red">Fallido</x-badge>
                  @break

                  @case('pagado')
                     <x-badge color="green">Pagado</x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>

            <x-table.td>{{ $pago->created_at }}</x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button data-pago="{{ $pago->uuid }}" size="xs" slim variant="link">
                  Detalles
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay ningún pago registrado.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
