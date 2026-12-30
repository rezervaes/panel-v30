@extends('asset.template.panel')

@section('contenido')
   <x-header.header_content titulo="Eventos"></x-header.header_content>

   <section>
      <x-cardhero titulo="Tabla de eventos" descripcion="Todos tus eventos registrados en Rezerva">
         <x-slot:botones>
            <x-buttons.button size="xs" command="show-modal" commandfor="modal_crear_evento" variant="soft" color="blue">
               Añadir evento
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.modulos.eventos.tabla.eventos', ['eventos' => $negocios->pluck('eventos')->flatten()])
      </x-cardhero>
   </section>
@endsection

@section('modales')
   @include('panel.modulos.eventos.modal.crear_evento')
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#crear_evento', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
