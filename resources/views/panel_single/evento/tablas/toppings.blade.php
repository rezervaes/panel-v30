<x-table class="bg-base-100">
   <x-slot:header>
      @foreach (['Topping', 'Entrada', 'Precio', 'Stock', 'Estado'] as $columna)
         <th class="px-5 py-3 text-start text-xs font-medium uppercase" scope="col">{{ $columna }}</th>
      @endforeach
   </x-slot:header>

   @forelse ($evento->toppings as $topping)
      <tr>
         <x-table.td class="py-3 font-medium">{{ $topping->nombre }}</x-table.td>
         <x-table.td>{{ $topping->entrada?->nombre ?? '—' }}</x-table.td>
         <x-table.td>{{ number_format((float) $topping->precio, 2, ',', '.') }}</x-table.td>
         <x-table.td>{{ $topping->stockable ? $topping->stock : 'Sin límite' }}</x-table.td>
         <x-table.td>
            <x-badge :color="$topping->visible ? 'green' : 'red'">{{ $topping->visible ? 'Visible' : 'Oculto' }}</x-badge>
         </x-table.td>
      </tr>
   @empty
      <tr><x-table.td colspan="5" class="py-3">Todavía no hay toppings.</x-table.td></tr>
   @endforelse
</x-table>
