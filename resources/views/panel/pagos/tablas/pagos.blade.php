<x-table class="border bg-base-100">
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Cliente</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Monto</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Estado</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Referencia</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($pagos as $pago)
         <tr>
            <x-table.td class="py-3 font-medium">
               <div class="flex flex-col gap-0.5">
                  <span>
                     {{ $pago->cliente['nombre'] }} {{ $pago->cliente['apellido'] }}
                  </span>

                  <span class="font-normal text-xs text-gray-500">
                     {{ $pago->cliente['email'] ?? 'Sin correo' }}
                  </span>
               </div>
            </x-table.td>
            <x-table.td>{{ number_format($pago->monto, 2, ',', '.') }} EUR</x-table.td>
            <x-table.td>
               @switch($pago->estado)
                  @case('pendiente')
                     <x-badge color="yellow">Pendiente de pago</x-badge>
                  @break

                  @case('pagado')
                     <x-badge color="green">Pagado</x-badge>
                  @break

                  @case('fallido')
                     <x-badge color="red">Fallido</x-badge>
                  @break

                  @case('reembolsado')
                     <x-badge color="red">Reembolsado</x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>

            <x-table.td>
               <span class="text-gray-500">
                  {{ $pago->referencia }}
               </span>
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.pago', ['pago' => $pago->uuid])" size="xs" slim variant="link">
                  Ver detalles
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
