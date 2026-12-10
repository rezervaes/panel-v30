<x-table class="bg-base-100 border">
   <thead class="bg-base-100">
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Nombre</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Negocio</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-end text-xs font-medium uppercase" scope="col"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($cartas as $carta)
         <tr>
            <x-table.td class="py-3 font-medium">{{ $carta->nombre }}</x-table.td>
            <x-table.td class="py-3 font-medium">{{ $carta->negocio->nombre }}</x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.carta', ['carta' => $carta->uuid])"
                  size="xs"
                  slim
                  variant="link">
                  Entrar
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay ninguna inscripción registrada.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
