<x-table>
   <thead>
      <x-table.th>Nombre</x-table.th>
      <x-table.th>Franja</x-table.th>
      <x-table.th></x-table.th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocio->horarios as $horario)
         <tr>
            <x-table.td>
               {{ ucfirst(Carbon\Carbon::parse($horario->dia)->locale('es')->translatedFormat('l')) }}
            </x-table.td>
            <x-table.td>
               <x-badge color="green">
                  {{ $horario->inicio }}h
               </x-badge>

               <x-badge color="red">
                  {{ $horario->fin }}h
               </x-badge>
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button data-get data-horario="{{ $horario->uuid }}" size="xs" slim color="red" variant="link">
                  Eliminar
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-5 font-medium">No hay ningun horario registrado.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
