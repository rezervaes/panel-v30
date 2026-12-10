@extends('asset.template.panel')

@php
   $panel_name = 'Negocios';
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :icono="$icono ?? null" :title="$panel_name">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_negocio" size="xs">
         Añadir negocio
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      @include('panel.negocios.tablas.negocios')
   </section>
@endsection

@section('modales')
   <x-drawers.drawer anchura="md"
      description="Registra un nuevo negocio."
      id="modal_crear_negocio"
      title="Crear negocio">
      <form action="{{ route('api.negocio.store') }}"
         class="grid grid-cols-1 gap-4 lg:grid-cols-2"
         id="crear_negocio"
         method="POST">
         @csrf
         <x-forms.input label="Nombre"
            name="nombre"
            rows="lg:2 df:1"
            size="sm" />
         <x-forms.input label="Dirección"
            name="direccion"
            rows="lg:2 df:1"
            size="sm" />
      </form>

      @slot('footer')
         <x-buttons.button color="neutral"
            command="close"
            commandfor="modal_crear_negocio"
            size="sm"
            type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="crear_negocio" size="sm" type="submit">
            Crear enlace
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-servicio]').on('click',
         function() {
            let res = $(this).data('servicio')
            console.log(res);
         })
   </script>

   <script type="module">
      FormRequest.create('#crear_negocio', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
