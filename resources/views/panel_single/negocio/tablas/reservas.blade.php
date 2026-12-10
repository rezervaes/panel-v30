<x-table class="bg-base-100">
   <colgroup>
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
   </colgroup>
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">cliente</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Fecha</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">estado</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocio->reservasServicios as $reserva)
         <tr>
            <x-table.td class="px-5 py-3 font-medium">
               <div class="flex flex-col gap-1">
                  <span>{{ $reserva->cliente['nombre'] }} {{ $reserva->cliente['apellido'] }}</span>
                  <span class="font-light text-gray-500 text-xs">{{ $reserva->cliente['email'] }} </span>
               </div>

               <div class="caja">
                  <span class="text-gray-500 font-normal text-sm">{{ $reserva->servicio['nombre'] }}</span>
               </div>
            </x-table.td>


            <x-table.td class="px-5 py-3 font-medium">
               <span>{{ Carbon\Carbon::parse($reserva->inicio)->translatedFormat('d F,  H:i\h') }}</span>
            </x-table.td>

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

                  @case('finalizado')
                     <x-badge color="gray">Finalizado</x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.reserva.servicio', ['reserva' => $reserva->uuid])" slim size="sm" variant="link">
                  Acceder
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay reservas registradas.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
