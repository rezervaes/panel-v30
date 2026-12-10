<x-table class="border">
   <colgroup>
      <col style="width:20%">
      <col style="width:auto">
      <col style="width:auto">
      <col style="width:auto">
      <col style="width:auto">
   </colgroup>
   <thead class="bg-base-200">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Cliente</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Hora</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Servicio</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Estado</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Empleado</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @foreach ($reservas as $reserva)
         <tr>
            <x-table.td class="font-medium">{{ $reserva->cliente['nombre'] }} {{ $reserva->cliente['apellido'] }}</x-table.td>
            <x-table.td>{{ Carbon\Carbon::parse($reserva->inicio)->format('H:i\h') }}</x-table.td>
            <x-table.td>{{ $reserva->servicio['nombre'] }} </x-table.td>
            <x-table.td>
               @switch($reserva->estado)
                  @case('pendiente')
                     <div class="flex items-center gap-2">
                        <x-badge color="yellow">Pendiente</x-badge>
                     </div>
                  @break

                  @case('confirmado')
                     <div class="flex items-center gap-2">
                        <x-badge color="green">Confirmado</x-badge>
                     </div>
                  @break

                  @case('cancelado')
                     <div class="flex items-center gap-2">
                        <x-badge color="red">Cancelado</x-badge>
                     </div>
                  @break

                  @case('terminado')
                     <div class="flex items-center gap-2">
                        <x-badge color="gray">Terminado</x-badge>
                     </div>
                  @break

                  @default
               @endswitch
            </x-table.td>
            <x-table.td class="py-3">
               {{ $reserva->empleado->nombre ?? 'Sin asignar' }}
            </x-table.td>
            <x-table.td class="py-3 text-end">
               <x-buttons.button slim :href="route('single.reserva.servicio', ['reserva' => $reserva->uuid])" size="xs" variant="link">
                  Detalles
               </x-buttons.button>
            </x-table.td>
         </tr>
      @endforeach
   </tbody>
</x-table>
