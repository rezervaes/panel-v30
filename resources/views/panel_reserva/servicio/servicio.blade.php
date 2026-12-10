@extends('asset.template.panel')

@php
   $panel_name = 'Datos del reserva';
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_editar_reserva" size="xs">
         Editar reserva
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid lg:grid-cols-1 grid-cols-1 gap-5 overflow-y-auto p-2">

      {{-- Seccion --}}
      <div class="caja space-y-5">
         <div>
            <span class="text-md font-medium">
               Datos del reserva
            </span>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_reserva.servicio.tablas.tabla')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_editar_reserva"
      title="Editar suscripción"
      description="Editar suscripción."
      anchura="md">
      <form id="editar_reserva" action="{{ route('api.reserva.servicio.update', ['reserva' => $reserva->uuid]) }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         @method('PUT')

         <x-forms.select size="sm" rows="lg:2 df:1" value="{{ $reserva->estado }}" name="estado" label="Estado de la reserva">
            <option value="pendiente">Pendiente</option>
            <option value="confirmado">Confirmado</option>
            <option value="cancelado">Cancelado</option>
            <option value="terminado">Terminado</option>
         </x-forms.select>
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_reserva">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="editar_reserva">
            Editar reserva
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-reserva]').on('click', function() {
         let res = $(this).data('reserva')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#editar_reserva', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
