<x-table>
   <thead>
      <x-table.th>Mes</x-table.th>
      <x-table.th class="text-end"></x-table.th>
   </thead>
   <tbody class="divide-y">
      @forelse ($ganancias as $mes => $monto)
         <tr>
            <x-table.td class="font-medium">
               {{ ucfirst(Carbon\Carbon::parse($mes . '-01')->locale('es')->translatedFormat('F Y')) }}
            </x-table.td>
            <x-table.td class="text-end">{{ number_format($monto, 2, ',', '.') }} EUR</x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td colspan="2" class="px-5 py-3 font-medium">No hay ingresos en los últimos seis meses.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
