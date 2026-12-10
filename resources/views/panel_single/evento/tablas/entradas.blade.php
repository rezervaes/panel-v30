<x-table class="bg-base-100">
   <x-slot:header>
      @foreach (['Entrada', 'Precio', 'Stock', 'Estado'] as $columna)
         <th class="px-5 py-3 text-start text-xs font-medium uppercase" scope="col">{{ $columna }}</th>
      @endforeach
   </x-slot:header>

   @forelse ($evento->entradas as $entrada)
      <tr>
         <x-table.td class="py-3 font-medium">{{ $entrada->nombre }}</x-table.td>
         <x-table.td>{{ number_format((float) $entrada->precio, 2, ',', '.') }}</x-table.td>
         <x-table.td>{{ $entrada->stockable ? $entrada->stock : 'Sin límite' }}</x-table.td>
         <x-table.td>
            <x-badge :color="$entrada->visible ? 'green' : 'red'">{{ $entrada->visible ? 'Visible' : 'Oculta' }}</x-badge>
         </x-table.td>
      </tr>
   @empty
      <tr><x-table.td colspan="4" class="py-3">Todavía no hay entradas.</x-table.td></tr>
   @endforelse
</x-table>
