<x-table class="border bg-base-100">
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Cliente</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Fecha</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Estado</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($suscripcion->reservas()->get() as $reserva)
         <tr>
            <x-table.td class="py-3 font-medium">{{ $reserva->cliente['nombre'] }} {{ $reserva->cliente['apellido'] }}</x-table.td>
            <x-table.td class="font-medium">{{ Carbon\Carbon::parse($reserva->inicio)->translatedFormat('l d F, H:i\h') }}</x-table.td>
            <x-table.td>
               @switch($reserva->estado)
                  @case('pendiente')
                     <x-badge color="yellow">Pendiente</x-badge>
                  @break

                  @case('aprobado')
                     <x-badge color="green">Activo</x-badge>
                  @break

                  @case('bloqueado')
                     <x-badge color="red">Bloqueado</x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>
            <x-table.td class="text-end">
               <x-buttons.button slim :href="route('single.reserva.suscripcion', ['reserva' => $reserva->uuid])" size="xs" variant="link">
                  Entrar
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay ninguna suscripción registrada.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
