@extends('asset.template.panel')

@php
   $panel_name = 'Cartas';
   $icono = 'heroicon-s-clipboard-document-list';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_cartas" size="xs">
         Añadir cartas
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      @include('panel.cartas.tablas.cartas')
   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_crear_cartas"
      title="Crear cartas"
      description="Registra un nuevo cartas."
      anchura="md">
      <form id="crear_cartas" action="{{ route('api.carta.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <x-forms.select size="sm" rows="lg:2 df:1" name="negocio_id" label="Negocio">
            @forelse (Auth::user()->negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @empty
               <option disabled value="">Ninguno</option>
            @endforelse
         </x-forms.select>

         <x-forms.input size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_cartas">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_cartas">
            Crear carta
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
      FormRequest.create('#crear_cartas', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
