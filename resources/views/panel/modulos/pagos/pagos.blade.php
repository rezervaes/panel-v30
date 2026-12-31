@extends('asset.template.panel')

@php
   $pagos = $negocios->pluck('pagos')->flatten(1);
   $pendientes = $pagos->where('estado', 'pendiente');
   $completados = $pagos->where('estado', 'pagado');
@endphp

@section('contenido')
   <x-header.header_content descripcion="Consulta todos los pagos relacionados con tus negocios" titulo="Pagos"></x-header.header_content>

   <section>
      <x-cardhero titulo="Tabla de pagos" descripcion="Todos tus pagos registrados en Rezerva">
         <x-slot:botones>
            <x-buttons.button size="xs" command="show-modal" commandfor="modal_crear_servicio" variant="soft" color="blue">
               Crear pago
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.modulos.pagos.tabla.pagos_pendientes', ['pagos_pendientes' => $pendientes])
      </x-cardhero>
   </section>

   <section>
      <x-cardhero titulo="Pagos procesados" descripcion="Pagos que se han procesado con éxito">
         @include('panel.modulos.pagos.tabla.pagos_completados', ['pagos_completados' => $completados])
      </x-cardhero>
   </section>
@endsection

@section('modales')
   @include('panel.modulos.pagos.modal.crear_pago')
   <section id="modales"></section>
@endsection

@section('scripts')
   <script type="module">
      $(document).on('click', 'button[data-pago]', function() {
         ApiRequest.get('/api/v1/pago/' + this.dataset.pago, {
            key: 'detalle-pago',
            trigger: this,
            success(res) {
               $('#modales').html(res.pago);
               RezervaUI.initClipboard();
            },
         });
      });
   </script>
@endsection
