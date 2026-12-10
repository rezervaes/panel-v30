@extends('asset.template.panel')

@php
   $panel_name = $suscripcion->nombre;
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_editar_suscripcion" size="xs">
         Editar suscripcion
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid lg:grid-cols-1 grid-cols-1 gap-5 overflow-y-auto p-2">

      {{-- Seccion --}}
      <div class="caja space-y-5">
         <div>
            <span class="text-md font-medium">
               Reservas
            </span>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.suscripcion.tablas.reservas')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_editar_suscripcion"
      title="Editar suscripción"
      description="Editar suscripción."
      anchura="md">
      <form id="editar_suscripcion" action="{{ route('api.suscripcion.update', ['suscripcion' => $suscripcion->uuid]) }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @method('PUT')

         <x-forms.input value="{{ $suscripcion->nombre }}" size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />
         <x-forms.textarea value="{{ $suscripcion->descripcion }}" size="sm" rows="lg:2 df:1" name="descripcion" label="Descripción" />
         <x-forms.file-input size="sm" rows="lg:2 df:1" name="icono" label="Icono" />
         <x-forms.file-input size="sm" rows="lg:2 df:1" name="banner" label="Banner" />
         <x-forms.input value="{{ $suscripcion->precio }}" type="number" min="0" step="0.01" size="sm" rows="lg:2 df:1" name="precio" label="Precio" />
         <x-forms.select size="sm" rows="lg:2 df:1" name="modalidad" value="{{ $suscripcion->modalidad }}" label="Modalidad">
            <option value="semanal">Semanal</option>
            <option value="mensual">Mensual</option>
            <option value="trimestral">Trimestral</option>
            <option value="semestral">Semestral</option>
            <option value="anual">Anual</option>
         </x-forms.select>

         {{-- Campo --}}
         <input class="hidden" name="visible" value="0" hidden />
         <x-forms.switch size="sm" :checked="$suscripcion->visible" rows="lg:2 df:1" name="visible" description="Activar suscripción para que sea visible." label="Visibilidad" />


      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_suscripcion">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="editar_suscripcion">
            Editar suscripcion
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-suscripcion]').on('click', function() {
         let res = $(this).data('suscripcion')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#editar_suscripcion', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
