<x-table id="opciones-pregunta" class="bg-base-100">
   <colgroup>
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
   </colgroup>
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Activo</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Precio</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($pregunta->opciones as $opcion)
         <tr>
            <x-table.td class="px-5 py-3 font-medium">
               <div class="flex flex-col gap-1">
                  <span>{{ $opcion->label }}</span>
               </div>
            </x-table.td>

            <x-table.td>
               @if ($opcion->visible)
                  <x-badge color="green">Activo</x-badge>
               @else
                  <x-badge color="red">No activo</x-badge>
               @endif
            </x-table.td>

            <x-table.td>
               <x-badge color="purple">{{ ucfirst(number_format($opcion->precio, 2, ',', '.')) }} EUR</x-badge>
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button type="button" :data-detalle="$opcion->uuid" slim size="sm" variant="link" aria-haspopup="dialog" aria-controls="modal_editar_opcion">
                  Editar
               </x-buttons.button>
               <span class="ms-3 inline-flex">
                  <x-buttons.delete :url="route('api.carta.pregunta-opcion.destroy', $opcion)" message="¿Eliminar esta opción de la pregunta?">Eliminar</x-buttons.delete>
               </span>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay opciones registradas para esta pregunta.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
