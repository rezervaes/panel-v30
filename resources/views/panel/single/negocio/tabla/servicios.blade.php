<x-table>
   <thead>
      <x-table.th>Nombre</x-table.th>
      <x-table.th>Precio</x-table.th>
      <x-table.th></x-table.th>
   </thead>
   <tbody class="divide-y">
      @forelse ($negocio->servicios as $servicio)
         @php
            $icono = $servicio->icono ? Storage::url($servicio->icono) : '/media/logo/logo.png';
         @endphp

         <tr>
            <x-table.td class="font-medium">
               <div class="flex items-center gap-3">
                  {{-- INFO --}}
                  <div class="flex flex-col gap-0.5 w-10 h-10">
                     <img class="border shadow rounded-xl h-10 w-10 object-cover" src="{{ $icono }}">
                  </div>

                  {{-- INFO --}}
                  <div class="flex flex-col gap-0.5">
                     <div class="flex items-center gap-1">
                        <span>{{ $servicio->nombre }}</span>
                     </div>

                     <span class="font-normal text-xs text-gray-500">{{ $servicio->descripcion }}</span>
                  </div>
               </div>
            </x-table.td>

            <x-table.td>{{ number_format($servicio->precio, 2, ',', '.') }} EUR</x-table.td>

            <x-table.td class="text-end">
               <x-buttons.button btnserpres data-get data-servicio="{{ $servicio->uuid }}" size="xs" slim variant="link">
                  Detalles
               </x-buttons.button>
            </x-table.td>
         </tr>
      @empty
         <tr>
            <x-table.td class="px-5 py-3 font-medium">No hay ningun servicio registrado.</x-table.td>
         </tr>
      @endforelse
   </tbody>
</x-table>

<script type="module">
   $('button[data-servicio]').on('click', function() {
      const id = $(this).data('servicio');
      const botones = $('[btnserpres]');

      ApiRequest.get('/api/v1/servicio/' + id, {
         trigger: this,

         before() {
            botones.prop('disabled', true);
         },

         success(res) {
            $('#modaltab').html(res.vista);
         },

         complete() {
            botones.prop('disabled', false);
         },
      });
   });
</script>
