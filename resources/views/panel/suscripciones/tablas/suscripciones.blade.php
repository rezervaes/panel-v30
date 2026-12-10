<x-table class="border bg-base-100">
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Negocio</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Precio</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Estado</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($suscripciones as $suscripcion)
         <tr>
            <x-table.td class="py-3 font-medium">{{ $suscripcion->nombre }}</x-table.td>
            <x-table.td>{{ $suscripcion->negocio->nombre }}</x-table.td>
            <x-table.td>{{ number_format($suscripcion->precio, 2, ',', '.') }}</x-table.td>
            <x-table.td>
               @if ($suscripcion->visible)
                  <x-badge color="green">Visible</x-badge>
               @else
                  <x-badge color="red">No visible</x-badge>
               @endif
            </x-table.td>
            <x-table.td class="text-end">
               <x-buttons.button slim :href="route('single.suscripcion', ['suscripcion' => $suscripcion->uuid])" size="xs" variant="link">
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
