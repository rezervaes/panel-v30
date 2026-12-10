<x-table class="border bg-base-100">
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Dirección</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Estado</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($liquidaciones as $liquidez)
         <tr>
            <x-table.td class="py-3 font-medium">{{ $liquidez->nombre }}</x-table.td>
            <x-table.td>{{ $liquidez->direccion }}</x-table.td>
            <x-table.td>
               @switch($liquidez->estado)
                  @case('pendiente')
                     <x-badge color="yellow">Pendiente de aprobación</x-badge>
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
               <x-buttons.button slim :href="route('single.liquidez', ['liquidez' => $liquidez->uuid])" size="xs" variant="link">
                  Entrar
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay ninguna liquidez registrada.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
