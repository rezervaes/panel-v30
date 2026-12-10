<x-table class="bg-base-100">
   <thead class="bg-base-100">
      <tr>
         <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Cliente</th>
         <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Estado</th>
         <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Recogida</th>
         <th class="text-muted-foreground-1 px-5 py-3 text-end text-xs font-medium uppercase" scope="col"></th>
      </tr>
   </thead>
   <tbody class="divide-y">
      @forelse ($pedidos as $pedido)
         <tr>
            <x-table.td class="py-3 font-medium">
               {{ trim(($pedido->cliente['nombre'] ?? '') . ' ' . ($pedido->cliente['apellido'] ?? '')) ?: '—' }}
            </x-table.td>
            <x-table.td>
               @switch($pedido->estado)
                  @case('pendiente')
                     <x-badge color="yellow">
                        Pendiente
                     </x-badge>
                  @break

                  @case('en cocina')
                     <x-badge color="blue">
                        En cocina
                     </x-badge>
                  @break

                  @case('preparado')
                     <x-badge color="green">
                        Preparado
                     </x-badge>
                  @break

                  @case('entregado')
                     <x-badge color="gray">
                        Entregado
                     </x-badge>
                  @break

                  @case('cancelado')
                     <x-badge color="red">
                        Cancelado
                     </x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>
            <x-table.td>{{ $pedido->fecha_recogida?->translatedFormat('l d \d\e F,  H:i\h') ?? '—' }}</x-table.td>
            <x-table.td class="p-0 text-end">
               <x-buttons.button color="neutral"
                  size="sm"
                  slim
                  variant="link">
                  Detalles
               </x-buttons.button>
            </x-table.td>

         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium" colspan="4">No hay ningún pedido registrado.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
