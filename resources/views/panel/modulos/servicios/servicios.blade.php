@extends('asset.template.panel')

@section('contenido')
   <x-header.header_content titulo="Servicios"></x-header.header_content>

   <section>
      <x-cardhero titulo="Tabla de servicios" descripcion="Todos tus servicios registrados en Rezerva">
         <x-slot:botones>
            <x-buttons.button size="xs" command="show-modal" commandfor="modal_crear_servicio" variant="soft" color="blue">
               Añadir servicio
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.modulos.servicios.tabla.servicios')
      </x-cardhero>
   </section>
@endsection

@section('modales')
   @include('panel.modulos.servicios.modal.crear_servicio')
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#crear_servicio', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
