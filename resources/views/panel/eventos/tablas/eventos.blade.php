<x-table class="bg-base-100">
   <thead class="bg-base-100">
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Nombre</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Fecha</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Dirección</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Estado</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-end text-xs font-medium uppercase" scope="col"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($eventos as $evento)
         <tr>
            <x-table.td class="py-3 font-medium">{{ $evento->nombre }}</x-table.td>
            <x-table.td>{{ Carbon\Carbon::parse($evento->fecha)->format('d/m/Y H:i\h') }}</x-table.td>
            <x-table.td>{{ $evento->direccion }}</x-table.td>
            <x-table.td>
               @if ($evento->visible)
                  <x-badge color="green">Visible</x-badge>
               @else
                  <x-badge color="red">No visible</x-badge>
               @endif
            </x-table.td>
            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.evento', ['evento' => $evento->uuid])"
                  size="xs"
                  slim
                  variant="link">
                  Entrar
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay ningun evento registrado.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
