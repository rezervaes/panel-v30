@extends('asset.template.full-panel')

@section('contenido')
   {{-- Sección --}}
   <section class="grid lg:grid-cols-[250px_1fr] lg:grid-rows-1 grid-rows-[auto_1fr] items-start overflow-hidden grid-cols-1 gap-3 p-3 h-full lg:pt-3 pt-19">

      {{-- Aside --}}
      <div class="lg:block hidden caja border rounded-xl p-3 space-y-4 divide-y">
         <div class="lg:block hidden pb-4">
            <x-calendario.mes :solo-futuro="false" />
         </div>

         <div class="lg:hidden block pb-4">
            <x-calendario.semana :solo-futuro="false" />
         </div>

         <div class="caja">
            <x-forms.select selector-negocio size="sm" label="Negocio">
               @foreach ($negocios as $negocio)
                  <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
               @endforeach
            </x-forms.select>
         </div>
      </div>

      {{-- Aside mobile --}}
      <div class="lg:hidden block caja space-y-3">
         <div class="lg:hidden block">
            <x-calendario.semana :solo-futuro="false" />
         </div>

         <div class="flex gap-2 items-center">
            <div class="flex-1">
               <x-forms.select selector-negocio size="sm">
                  @foreach ($negocios as $negocio)
                     <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
                  @endforeach
               </x-forms.select>
            </div>

            <div class="lg:hidden block flex items-center justify-between gap-4">
               <x-buttons.button size="sm" command="show-modal" commandfor="modal_crear_reserva" color="blue">
                  Crear reserva
               </x-buttons.button>
            </div>
         </div>
      </div>

      {{-- Calendario --}}
      <div class="caja grid lg:grid-rows-[1fr] grid-rows-1 gap-3 h-full overflow-y-auto">
         <!-- Table -->
         <div class="min-w-full h-full">
            <div class="h-full border border-table-line rounded-lg overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb">
               <div class="relative lg:flex hidden py-3 px-4 border-b border-table-line flex items-center justify-between">
                  <!-- Header -->
                  <div class="relative lg:block hidden flex-1 max-w-xs">
                     00:00:00
                  </div>

                  <!-- Header -->
                  <div class="relative lg:block hidden">
                     <x-buttons.button size="sm" command="show-modal" commandfor="modal_crear_reserva" color="blue">
                        Crear reserva
                     </x-buttons.button>
                  </div>
               </div>
               <!-- End Header -->

               <table class="min-w-full divide-y divide-table-line">
                  <thead>
                     <x-table.th>
                        Cliente
                     </x-table.th>

                     <x-table.th class="lg:table-cell hidden">
                        Servicio
                     </x-table.th>

                     <x-table.th class="lg:table-cell hidden">
                        Estado
                     </x-table.th>

                     <x-table.th>

                     </x-table.th>
                  </thead>
                  <tbody tabla-reservas class="divide-y divide-table-line">
                     <tr>
                        <td class="p-5">
                           <x-loader size="7" />
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <!-- End Table -->
      </div>
   </section>

   <template id="tmp_loader">
      <tr>
         <td>
            <div class="h-100">
               <x-skeleton />
            </div>
         </td>
      </tr>
   </template>

   <template id="tmp_loader_circle">

      <tr>
         <td class="p-4">
            <x-loader size="7" />
         </td>
      </tr>
   </template>
@endsection

@section('modales')
   @include('panel.pantallas.calendario.modal.crear_reserva')
   <section id="modalescarga"></section>
@endsection

@section('scripts')
   <script type="module">
      let negocio = $('select[selector-negocio]').val();
      let fecha = null;

      // Cambio de negocio
      $('select[selector-negocio]').on('change', function() {
         negocio = $(this).val();
         reservas();
      });

      // Calendario mensual
      document.addEventListener('calendario:seleccion', function(e) {
         fecha = e.detail.fecha;
         reservas();
      });

      // Calendario semanal
      document.addEventListener('week-calendar:change', function(e) {
         fecha = e.detail.date;
         reservas();
      });

      // Carga inicial
      reservas();

      function reservas() {
         if (!negocio) return;
         let loader = document.getElementById('tmp_loader_circle');

         ApiRequest.get('/api/v1/negocio/' + negocio, {
            key: 'reservas-calendario',
            data: {
               query: 'reservas',
               ...(fecha && {
                  fecha
               })
            },
            before() {
               $('tbody[tabla-reservas]').empty().append(loader.content.cloneNode(true));
            },
            success(res) {
               $('tbody[tabla-reservas]').html(res.reservas);
            }
         });
      }

      $(document).on('click', 'button[data-reserva]', function() {
         ApiRequest.get('/api/v1/reserva/' + this.dataset.reserva, {
            key: 'detalle-reserva',
            trigger: this,
            success(res) {
               $('#modalescarga').html(res.reserva);
               RezervaUI.initSelects();

               FormRequest.create('#actualizar_reserva', {
                  loadingText: 'Guardando...',
                  success() {
                     document.getElementById('modal_actualizar_reserva').close();
                     reservas();
                  },
               });
            },
         });
      });
   </script>
@endsection
