<x-table class="border bg-base-100">
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Activo</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($inscripciones as $inscripcion)
         <tr>
            <x-table.td class="py-3 font-medium">{{ $inscripcion->nombre }}</x-table.td>
            <x-table.td>
               @if ($inscripcion->activo)
                  <x-badge color="green">Activo</x-badge>
               @else
                  <x-badge color="red">No activo</x-badge>
               @endif
            </x-table.td>
            <x-table.td class="text-end">
               <x-buttons.button slim :href="route('single.inscripcion', ['inscripcion' => $inscripcion->uuid])" size="xs" variant="link">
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
