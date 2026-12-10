@extends('asset.template.panel')

@php
   $panel_name = 'Inscripciones';
   $icono = 'heroicon-s-clipboard-document-list';
@endphp

@section('heder')
   <x-section-header :icono="$icono ?? null" :title="$panel_name">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_inscripcion" size="xs">
         Añadir inscripcion
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      @include('panel.inscripciones.tablas.inscripciones')
   </section>
@endsection

@section('modales')
   <x-drawers.drawer anchura="md" description="Registra un nuevo inscripción." id="modal_crear_inscripcion" title="Crear inscripción">
      <form action="{{ route('api.inscripcion.store') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_inscripcion" method="POST">
         @csrf
         <x-forms.input label="Nombre" name="nombre" rows="lg:2 df:1" size="sm" />
         <x-forms.select label="Negocio" name="negocio_id" rows="lg:2 df:1" size="sm">
            @forelse (Auth::user()->negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @empty
               <option disabled value="">Ninguno</option>
            @endforelse
         </x-forms.select>
      </form>

      @slot('footer')
         <x-buttons.button color="neutral" command="close" commandfor="modal_crear_inscripcion" size="sm" type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="crear_inscripcion" size="sm" type="submit">
            Crear enlace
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
      FormRequest.create('#crear_inscripcion', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
