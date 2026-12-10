@extends('asset.template.panel')

@php
   $panel_name = $inscripcion->nombre;
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_producto" size="xs">
         Añadir producto
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid lg:grid-cols-1 grid-cols-1 gap-5 overflow-y-auto p-2">

      {{-- Seccion --}}
      <div class="caja space-y-5">
         <div>
            <span class="text-md font-medium">
               Productos
            </span>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.inscripcion.tablas.productos')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_crear_producto"
      title="Crear producto nuevo"
      description="Registra un nuevo producto de inscripción."
      anchura="md">
      <form id="crear_producto" action="{{ route('api.inscripcion.producto.store', ['inscripcion' => $inscripcion->uuid]) }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <input type="hidden" name="inscripcion_id" value="{{ $inscripcion->uuid }}">

         {{-- Campo --}}
         <x-forms.input size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />

         {{-- Campo --}}
         <x-forms.textarea size="sm" rows="lg:2 df:1" name="descripcion" label="Descripción" />

         {{-- Campo --}}
         <x-forms.file-input size="sm" rows="lg:2 df:1" name="icono" label="Icono" />

         {{-- Campo --}}
         <x-forms.input type="number" min="0" step="0.01" size="sm" rows="lg:2 df:1" name="precio" label="Precio" value="0" />

         <hr class="col-span-full my-3">

         {{-- Campo --}}
         <x-forms.switch size="sm" rows="lg:2 df:1" name="activo" description="Activar producto para que sea visible." label="Activar servicio" />

      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_producto">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_producto">
            Crear producto
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-inscripcion]').on('click', function() {
         let res = $(this).data('inscripcion')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#crear_producto', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
