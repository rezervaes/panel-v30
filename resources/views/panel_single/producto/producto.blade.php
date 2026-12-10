@extends('asset.template.panel')

@php
   $panel_name = $producto->nombre;
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_editar_producto" size="xs">
         Editar producto
      </x-buttons.button>

      <x-buttons.button command="show-modal" commandfor="modal_add_reserva" size="xs">
         Añadir reserva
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
            @include('panel_single.producto.tablas.reservas')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_editar_producto"
      title="Editar producto"
      description="Editar producto de inscripción."
      anchura="md">
      <form id="editar_producto" action="{{ route('api.inscripcion.producto.update', ['producto' => $producto->uuid]) }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         @method('PUT')
         <input type="hidden" name="producto_id" value="{{ $producto->uuid }}">

         {{-- Campo --}}
         <x-forms.input value="{{ $producto->nombre }}" size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />

         {{-- Campo --}}
         <x-forms.textarea value="{{ $producto->descripcion }}" size="sm" rows="lg:2 df:1" name="descripcion" label="Descripción" />

         {{-- Campo --}}
         <x-forms.file-input size="sm" rows="lg:2 df:1" name="icono" label="Icono" />

         {{-- Campo --}}
         <x-forms.input value="{{ $producto->precio }}" type="number" min="0" step="0.01" size="sm" rows="lg:2 df:1" name="precio" label="Precio" />

         <hr class="col-span-full my-3">

         {{-- Campo --}}
         <input class="hidden" name="activo" value="0" hidden />
         <x-forms.switch size="sm" :checked="$producto->activo" rows="lg:2 df:1" name="activo" description="Activar producto para que sea visible." label="Activar producto" />

      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_producto">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="editar_producto">
            Editar producto
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <x-drawers.drawer
      id="modal_add_reserva"
      title="Editar producto"
      description="Editar producto de inscripción."
      anchura="md">
      <form id="add_reserva" action="{{ route('api.reserva.inscripcion.store', ['inscripcion' => $producto->inscripcion->uuid]) }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <input type="hidden" name="producto_id" value="{{ $producto->uuid }}">

         {{-- Campo --}}
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" />

         {{-- Campo --}}
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" />

         {{-- Campo --}}
         <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[email]" label="Correo electrónico" helper="Para enviar una copia de la reserva al cliente." />

         <hr class="col-span-full my-3">

         {{-- Campo --}}
         <x-forms.switch size="sm" rows="lg:2 df:1" name="conf[env_pago]" description="Envia un WhatsApp al cliente para generar un enlace de pago." label="Enviar enlace de pago" :enable-fields="['telefono']" />

         {{-- Campo --}}
         <x-forms.input size="sm" rows="lg:2 df:1" name="telefono" label="Teléfono" />
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_add_reserva">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="add_reserva">
            Crear reserva
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-producto]').on('click', function() {
         let res = $(this).data('producto')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#editar_producto', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      FormRequest.create('#add_reserva', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            // window.location.reload();
         },
      });
   </script>
@endsection
