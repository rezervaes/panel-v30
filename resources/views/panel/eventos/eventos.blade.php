@extends('asset.template.panel')

@php
   $panel_name = 'Eventos';
   $icono = 'heroicon-s-megaphone';
@endphp

@section('heder')
   <x-section-header :icono="$icono ?? null" :title="$panel_name">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_evento" size="xs">
         Añadir evento
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">

      {{-- Entradas --}}
      <div class="caja overflow-hidden rounded-xl border">
         <div class="flex items-center justify-between border-b p-4">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Nombre
               </span>

               <span class="text-xs text-gray-500">
                  Lista de eventos registrados
               </span>
            </div>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel.eventos.tablas.eventos')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer anchura="md" description="Registra un nuevo evento." id="modal_crear_evento" title="Crear evento">
      <form action="{{ route('api.evento.store') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_evento" method="POST">
         @csrf

         <x-forms.select label="Negocio" name="negocio_id" rows="lg:2 df:1" size="sm">
            @foreach (Auth::user()->negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @endforeach
         </x-forms.select>

         <x-forms.input label="Nombre" name="nombre" rows="lg:2 df:1" size="sm" />

         <x-forms.textarea label="Descripción" name="descripcion" rows="lg:2 df:1" size="sm" />

         <x-forms.input label="Dirección" name="direccion" rows="lg:1 df:1" size="sm" />

         <x-forms.input label="Ciudad" name="ciudad" rows="lg:1 df:1" size="sm" />

         <x-forms.input label="Fecha y hora" name="fecha" rows="lg:2 df:1" size="sm" type="datetime-local" value="{{ Carbon\Carbon::now()->format('Y-m-d H:i') }}" />

         <hr class="col-span-full my-2" />

         <x-forms.switch description="Dejar el evento visible para los usuarios." label="Visible" name="visible" rows="lg:2 df:1" size="sm" />

         <hr class="col-span-full my-2" />

         <x-forms.switch description="Permitir pagos en línea para este evento." label="Pago online" name="pago_online" rows="lg:2 df:1" size="sm" />

         <x-forms.switch description="Permitir pagos manuales para este evento." label="Pago manual" name="pago_manual" rows="lg:2 df:1" size="sm" />
      </form>

      @slot('footer')
         <x-buttons.button color="neutral" command="close" commandfor="modal_crear_evento" size="sm" type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="crear_evento" size="sm" type="submit">
            Crear evento
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-evento]').on('click',
         function() {
            let res = $(this).data('evento')
            console.log(res);
         })
   </script>

   <script type="module">
      FormRequest.create('#crear_evento', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
