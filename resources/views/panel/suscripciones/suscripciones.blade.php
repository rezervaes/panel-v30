@extends('asset.template.panel')

@php
   $panel_name = 'Suscripciones';
   $icono = 'heroicon-s-receipt-refund';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_suscripcion" size="xs">
         Añadir suscripción
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      @include('panel.suscripciones.tablas.suscripciones')
   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_crear_suscripcion"
      title="Crear suscripcion"
      description="Registra un nuevo suscripcion."
      anchura="md">
      <form id="crear_suscripcion" action="{{ route('api.suscripcion.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <x-forms.select size="sm" rows="lg:2 df:1" name="negocio_id" label="Negocio">
            @foreach (Auth::user()->negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @endforeach
         </x-forms.select>

         <x-forms.input size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />
         <x-forms.textarea size="sm" rows="lg:2 df:1" name="descripcion" label="Descripción" />
         <x-forms.file-input size="sm" rows="lg:2 df:1" name="icono" label="Icono" />
         <x-forms.file-input size="sm" rows="lg:2 df:1" name="banner" label="Banner" />
         <x-forms.input type="number" min="0" step="0.01" value="0" size="sm" rows="lg:2 df:1" name="precio" label="Precio" />
         <x-forms.select size="sm" rows="lg:2 df:1" name="modalidad" label="Modalidad">
            <option value="semanal">Semanal</option>
            <option value="mensual">Mensual</option>
            <option value="trimestral">Trimestral</option>
            <option value="semestral">Semestral</option>
            <option value="anual">Anual</option>
         </x-forms.select>
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_suscripcion">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_suscripcion">
            Crear suscripción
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
      FormRequest.create('#crear_suscripcion', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
