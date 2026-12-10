<x-table class="bg-base-100">
   <colgroup>
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
      <col style="width: 20%">
   </colgroup>
   <thead class="bg-base-100">
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Nombre</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Activo</th>
      <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Rol</th>
      <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocio->empleados as $empleado)
         <tr>
            <x-table.td class="px-5 py-3 font-medium">
               <div class="flex flex-col gap-1">
                  <span>{{ $empleado->nombre }} {{ $empleado->apellido }}</span>
                  <span class="font-light text-gray-500 text-xs">{{ $empleado->email }} </span>
               </div>
            </x-table.td>

            <x-table.td>
               @if ($empleado->visible)
                  <x-badge color="green">Activo</x-badge>
               @else
                  <x-badge color="red">No activo</x-badge>
               @endif
            </x-table.td>

            <x-table.td>
               <x-badge color="gray">{{ ucfirst($empleado->rol) }}</x-badge>
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.empleado', ['empleado' => $empleado->uuid])" slim size="sm" variant="link">
                  Acceder
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay ningún empleado registrado.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>
