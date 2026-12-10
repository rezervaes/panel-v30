@extends('asset.template.panel')

@php
   $panel_name = 'Servicios';
   $icono = 'heroicon-s-bolt';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_servicio" size="xs">
         Añadir servicio
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      @include('panel.servicios.tablas.servicios')
   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_crear_servicio"
      title="Crear servicio"
      description="Registra un nuevo servicio."
      anchura="md">
      <form id="crear_servicio" action="{{ route('api.servicio.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <x-forms.input size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />
         <x-forms.input type="number" step="0.01" min="0" value="0" size="sm" rows="lg:2 df:1" name="precio_base" label="Precio" />
         <x-forms.select size="sm" rows="lg:2 df:1" name="negocio_id" label="Negocio">
            @forelse ($negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @empty
               <option disabled value="">Ninguno</option>
            @endforelse
         </x-forms.select>
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_servicio">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_servicio">
            Crear servicio
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-servicio]').on('click', function() {
         let res = $(this).data('servicio')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#crear_servicio', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
