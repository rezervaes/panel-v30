<x-table class="p-0 bg-base-100">
   <colgroup>
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
   </colgroup>
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Precio</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Visible</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($categoria->articulos as $articulo)
         <tr>
            <x-table.td class="px-5 py-3 font-medium">
               <div class="flex flex-col items-start gap-1">
                  <span>{{ $articulo->nombre }} </span>
                  <span class="font-light text-gray-500 text-xs">{{ \Illuminate\Support\Str::limit($articulo->descripcion, 80) }}</span>
               </div>
            </x-table.td>

            <x-table.td class="px-5 py-3 font-medium">
               <span>{{ number_format($articulo->precio, 2, ',', '.') }} EUR</span>
            </x-table.td>

            <x-table.td>
               @if ($articulo->visible)
                  <x-badge color="green">Activo</x-badge>
               @else
                  <x-badge color="red">No activo</x-badge>
               @endif
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.carta.articulo', ['articulo' => $articulo->uuid])" slim size="xs" variant="link">
                  Acceder
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td colspan="4" class="px-5 py-3 font-medium">No hay artículos registrados en esta categoría.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
