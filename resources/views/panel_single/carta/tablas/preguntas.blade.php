<x-table class="p-0 bg-base-100">
   <colgroup>
      <col style="width: 20%">
      <col style="width: 20%">
   </colgroup>
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($carta->preguntas as $pregunta)
         <tr>
            <x-table.td class="px-5 py-3 font-medium">
               <div class="flex flex-col gap-1">
                  <span>{{ $pregunta->label }} </span>
                  <span class="font-light text-gray-500 text-xs">Opciones: {{ $pregunta->opciones->count() }} </span>
               </div>
            </x-table.td>
            {{-- 
            <x-table.td>
               @if ($pregunta->visible)
                  <x-badge color="green">Activo</x-badge>
               @else
                  <x-badge color="red">No activo</x-badge>
               @endif
            </x-table.td> --}}

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.carta.pregunta', ['pregunta' => $pregunta->uuid])" slim size="xs" variant="link">
                  Acceder
               </x-buttons.button>
               <span class="ms-3 inline-flex">
                  <x-buttons.delete :url="route('api.carta.pregunta.destroy', $pregunta)" message="¿Eliminar esta pregunta? Se eliminarán sus opciones y se quitará de todos los artículos.">Eliminar</x-buttons.delete>
               </span>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay ninguna pregunta registrada.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
