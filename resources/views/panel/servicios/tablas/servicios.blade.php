<x-table class="border bg-base-100">
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Precio</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Estado</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocios as $negocio)
         <tr class="bg-base-300">
            <x-table.td colspan="4" class="px-5 py-3 font-medium">{{ $negocio->nombre }}</x-table.td>
         </tr>

         @forelse ($negocio->servicios as $servicio)
            <tr>
               <x-table.td class="px-5 py-3 font-medium">{{ $servicio->nombre }}</x-table.td>
               <x-table.td>{{ number_format($servicio->precio_base, 2, ',', '.') }} EUR</x-table.td>
               <x-table.td>
                  @if ($servicio->visible)
                     <x-badge color="green">Visible</x-badge>
                  @else
                     <x-badge color="red">No visible</x-badge>
                  @endif
               </x-table.td>
               <x-table.td class="text-end">
                  <x-buttons.button slim :href="route('single.servicio', ['servicio' => $servicio->uuid])" size="sm" variant="link">
                     Entrar
                  </x-buttons.button>
               </x-table.td>
            </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay servicios registrados</x-table.td>
            </tr>
         @endforelse

      @empty
         <tr>
            <x-table.td class="py-3 font-medium">No hay negocios registrados</x-table.td>
         </tr>
      @endforelse

   </tbody>
</x-table>
