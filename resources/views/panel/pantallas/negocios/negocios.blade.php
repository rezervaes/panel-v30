@extends('asset.template.panel')

@section('contenido')
   <x-header.header_content titulo="Negocios"></x-header.header_content>

   <section>
      <x-cardhero titulo="Tabla de negocios" descripcion="Todos tus negocios registrados en Rezerva.es">
         <x-slot:botones>
            <x-buttons.button size="xs" command="show-modal" commandfor="modal_crear_negocio" variant="soft" color="blue">
               Añadir negocio
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.pantallas.negocios.tabla.negocios')
      </x-cardhero>
   </section>
@endsection

@section('modales')
   <x-drawers.drawer anchura="md" description="Registra un nuevo negocio." id="modal_crear_negocio" title="Crear negocio">
      <form action="{{ route('api.negocio.store') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_negocio" method="POST">
         @csrf
         <x-forms.input label="Nombre" name="nombre" rows="lg:2 df:1" size="sm" />
         <x-forms.input label="Dirección" name="direccion" rows="lg:2 df:1" size="sm" />
         <x-forms.input label="Código postal" name="c_postal" size="sm" />
         <x-forms.input label="Ciudad" name="ciudad" size="sm" />
      </form>

      @slot('footer')
         <x-buttons.button color="neutral" command="close" commandfor="modal_crear_negocio" size="sm" type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="crear_negocio" size="sm" type="submit">
            Crear negocio
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#crear_negocio', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
