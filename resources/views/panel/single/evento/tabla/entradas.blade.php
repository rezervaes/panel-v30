<x-table>
   <tbody class="divide-y">
      @forelse ($entradas as $entrada)
         @php
            $icono = $entrada->icono ? Storage::url($entrada->icono) : '/media/logo/logo.png';
         @endphp

         <tr>
            <x-table.td class="font-medium">

               <div class="flex items-center gap-2.5">
                  {{-- ICONO --}}
                  <div class="relative w-10 h-10">
                     <img src="{{ $icono }}" class="absolute top-0 bottom-0 size-10 aspect-1/1 w-10 h-10 object-cover border rounded-lg" alt="">
                  </div>

                  {{-- INFO --}}
                  <div class="flex flex-col gap-0.5">
                     <div class="flex items-center gap-1">
                        <span>{{ $entrada->nombre }}</span>
                     </div>

                     <span class="font-normal text-xs text-gray-500">{{ $entrada->descripcion }}</span>
                  </div>
               </div>
            </x-table.td>

            <x-table.td class="font-medium">
               <span>{{ number_format($entrada->precio, 2, ',', '.') }} EUR</span>
            </x-table.td>

            <x-table.td class="font-medium">
               @switch($entrada->visible)
                  @case(true)
                     <x-badge color="green">
                        Público
                     </x-badge>
                  @break

                  @case(false)
                     <x-badge color="red">
                        Inactivo
                     </x-badge>
                  @break

                  @default
               @endswitch
            </x-table.td>

            <x-table.td class="font-medium">
               @if ($entrada->stockable)
                  <div class="caja">
                     <x-badge color="gray">
                        {{ $entrada->stock }} disponibles
                     </x-badge>
                  </div>
               @else
                  <div class="caja">
                     <x-badge color="gray">
                        Sin límite
                     </x-badge>
                  </div>
               @endif
            </x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button data-entrada="{{ $entrada->uuid }}" data-evento="{{ $entrada->evento->uuid }}" size="xs" slim variant="link">
                  Detalles
               </x-buttons.button>
            </x-table.td>
         </tr>
         @empty
            <tr>
               <x-table.td class="px-5 py-3 font-medium">No hay ningun evento registrado.</x-table.td>
            </tr>
         @endforelse
      </tbody>
   </x-table>

   <script type="module">
      $(document).on('click', 'button[data-entrada]', function() {
         ApiRequest.get('/api/v1/evento/' + this.dataset.evento + '/entrada/' + this.dataset.entrada, {
            trigger: this,
            success(res) {
               $('#modales').html(res.entrada);
               RezervaUI.initClipboard();
            },
         });
      });
   </script>
