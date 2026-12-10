<x-table class="bg-base-100 border">
   <thead class="bg-base-100">
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Nombre</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Dirección
      </th>
      <th class="text-muted-foreground-1 px-5 py-3 text-start text-xs font-medium uppercase" scope="col">Estado</th>
      <th class="text-muted-foreground-1 px-5 py-3 text-end text-xs font-medium uppercase" scope="col"></th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocios as $negocio)
         @php
            $icono = $negocio->icono ? Storage::url($negocio->icono) : '/media/logo/logo.png';
         @endphp
         <tr>
            <x-table.td class="py-3 font-medium">
               <div class="flex items-center gap-2">
                  <div class="relative">
                     <img alt="" class="size-7 rounded-lg" src="{{ $icono }}">
                     @if ($negocio->verificado)
                        <x-heroicon-s-check-circle class="absolute -right-2 -top-2 size-5 rounded-full bg-white text-blue-500" />
                     @endif
                  </div>
                  <span>{{ $negocio->nombre }}</span>
               </div>
            </x-table.td>
            <x-table.td>{{ $negocio->direccion }}</x-table.td>
            <x-table.td>
               @switch($negocio->estado)
                  @case('pendiente')
                     <x-badge color="yellow">Pendiente de aprobación</x-badge>
                  @break

                  @case('aprobado')
                     <x-badge color="green">Activo</x-badge>
                  @break

                  @case('bloqueado')
                     <x-badge color="red">Bloqueado</x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>
            <x-table.td class="text-end">
               <x-buttons.button :href="route('single.negocio', ['negocio' => $negocio->uuid])"
                  size="xs"
                  slim
                  variant="link">
                  Entrar
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay ningún negocio registrado.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>
