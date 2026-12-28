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

         <div class="caja">
            <x-forms.select selector-negocio size="sm" label="Negocio">
               @foreach ($negocios as $negocio)
                  <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
               @endforeach
            </x-forms.select>
         </div>

         <div class="lg:hidden block flex items-center justify-between gap-4">
            <x-forms.input class="lg:sm" size="xs" placeholder="Negocio" />

            <x-buttons.button command="show-modal" commandfor="modal_crear_enlace_pago" size="xs" class="ml-auto" variant="solid">
               Añadir reserva
            </x-buttons.button>
         </div>
      </div>

      {{-- Calendario --}}
      <div class="caja grid lg:grid-rows-[auto_1fr] grid-rows-1 gap-3 h-full overflow-y-auto">
         <!-- Table -->
         <div class="min-w-full">
            <div class="border border-table-line rounded-lg overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb">
               <div class="py-3 px-4 border-b border-table-line flex justify-between">
                  <!-- Header -->
                  <div class="relative flex-1 max-w-xs">
                     <x-forms.input size="sm" placeholder="Búsqueda por cliente, UUID..." class="" />
                  </div>

                  <!-- Header -->
                  <div class="relative">
                     <x-buttons.button size="sm" command="show-modal" commandfor="modal_crear_reserva" color="blue">
                        Crear reserva
                     </x-buttons.button>
                  </div>
               </div>
               <!-- End Header -->

               <table class="min-w-full divide-y divide-table-line">
                  <tbody tabla-reservas class="divide-y divide-table-line">
                     <tr>
                        <td>
                           <div class="h-100">
                              <x-skeleton />
                           </div>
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
@endsection

@section('modales')
   @include('panel.pantallas.calendario.modal.crear_reserva')
@endsection

@section('scripts')
   <script type="module">
      $('select[selector-negocio]').on('change', function() {
         let negocio = $(this).val();
         reservas(negocio);
      });

      function reservas(negocio) {
         // Peticion
         ApiRequest.get('/api/v1/negocio/' + negocio + '/reservas', {
            success(res) {
               console.log(res);
            },
            complete(res) {
               console.log(res);
            }
         })
      }
   </script>
@endsection
