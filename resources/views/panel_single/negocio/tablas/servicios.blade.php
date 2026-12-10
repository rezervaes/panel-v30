<x-table class="bg-base-100">
   <colgroup>
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
   </colgroup>
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Precio</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Estado</th>
      <th scope="col" class="px-0 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocio->servicios as $servicio)
         <tr>
            <x-table.td class="px-5 py-3 font-medium">
               <div class="flex flex-col">
                  <span>{{ $servicio->nombre }} </span>
               </div>
            </x-table.td>

            <x-table.td class="px-5 py-3 font-medium">
               {{ number_format($servicio->precio_base, 2, ',', '.') }} EUR
            </x-table.td>

            <x-table.td>
               @if ($servicio->visible)
                  <x-badge color="green">Visible</x-badge>
               @else
                  <x-badge color="red">No visible</x-badge>
               @endif
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.servicio', ['servicio' => $servicio->uuid])" size="sm" slim variant="link">
                  Acceder
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay ningún servicio registrado.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
