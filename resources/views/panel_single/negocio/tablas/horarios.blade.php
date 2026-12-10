<x-table class="bg-base-100">
   <thead class="bg-base-100">
      <tr>
         <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase">Día o fecha</th>
         <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase">Franja</th>
         <th scope="col" class="px-5 py-3 text-start text-xs font-medium uppercase">Tipo</th>
         <th scope="col" class="px-5 py-3 text-end text-xs font-medium uppercase">Acciones</th>
      </tr>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocio->horarios as $horario)
         <tr>
            <x-table.td class="font-medium py-4">{{ $horario->fecha?->format('d/m/Y') ?? ($dias[$horario->dia] ?? '—') }}</x-table.td>
            <x-table.td>{{ $horario->franja_inicio }}–{{ $horario->franja_final }}</x-table.td>
            <x-table.td>
               <x-badge :color="$horario->bloqueo ? 'red' : 'green'">
                  {{ $horario->bloqueo ? 'Bloqueada' : 'Disponible' }}
               </x-badge>
            </x-table.td>
            <x-table.td class="text-end">
               <div class="flex justify-end gap-2">
                  <x-buttons.button :commandfor="'modal_horario_' . $horario->uuid" command="show-modal" size="xs" variant="link" slim>Editar</x-buttons.button>
                  <form method="POST" action="{{ route('api.negocio.horario.destroy', [$negocio, $horario]) }}" data-horario-form data-confirmacion="¿Eliminar esta franja?">
                     @csrf
                     @method('DELETE')
                     <x-buttons.button type="submit" size="xs" variant="link" slim>Eliminar</x-buttons.button>
                  </form>
               </div>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td colspan="4" class="font-medium py-4">Todavía no hay franjas registradas.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
