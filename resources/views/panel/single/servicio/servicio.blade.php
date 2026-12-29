@extends('asset.template.panel')

@section('contenido')
   <x-header.header_content titulo="Información de {{ $servicio->nombre }}">
      <x-buttons.button size="sm" command="show-modal" commandfor="modal_actualizar_servicio" variant="solid" color="blue">
         Editar
      </x-buttons.button>
   </x-header.header_content>

   {{-- Sección reservas --}}
   <section class="overflow-x-auto">
      <x-cardhero titulo="Reservas" descripcion="lista resumida de los reservas registrados.">
         @include('panel.single.servicio.tabla.reservas')
      </x-cardhero>
   </section>
@endsection

@section('modales')
   <section id="modaltab"></section>
   @include('panel.single.servicio.modal.actualizar_servicio')
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#editar_negocio', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      $(document).on('click', 'button[data-reserva]', function() {
         ApiRequest.get('/api/v1/reserva/' + this.dataset.reserva, {
            key: 'detalle-reserva',
            trigger: this,
            success(res) {
               $('#modaltab').html(res.reserva);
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
