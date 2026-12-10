<x-table class="p-0 bg-base-100">
   <colgroup>
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
   </colgroup>
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Descripción</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($articulo->preguntas as $pregunta)
         <tr>
            <x-table.td class="px-5 py-3 font-medium">
               <div class="flex flex-col items-start gap-1">
                  <span>{{ $pregunta->label }} </span>
               </div>
            </x-table.td>

            <x-table.td class="px-5 py-3">
               {{ \Illuminate\Support\Str::limit($pregunta->descripcion, 80) }}
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.carta.pregunta', ['pregunta' => $pregunta->uuid])" slim size="xs" variant="link">
                  Acceder
               </x-buttons.button>
               <span class="ms-3 inline-flex">
                  <x-buttons.delete :url="route('api.carta.articulo-pregunta.destroy', $pregunta->pivot)" message="¿Quitar esta pregunta del artículo? La pregunta y sus opciones se conservarán.">Quitar del artículo</x-buttons.delete>
               </span>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay preguntas asociadas al artículo.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
