@extends('asset.template.panel')

@php
   $panel_name = $negocio->nombre;
   $icono = 'heroicon-s-briefcase';
   $dias = \App\Models\Negocio\NegocioHorario::DIAS;
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_editar_negocio" size="xs">
         Editar negocio
      </x-buttons.button>

   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid lg:grid-cols-1 grid-cols-1 gap-7">

      <section class="caja border rounded-xl overflow-hidden">
         <div class="flex justify-between p-4 items-center border-b">
            <h2 class="text-sm font-medium">Horario</h2>
            <x-buttons.button command="show-modal" commandfor="modal_horario_nuevo" variant="link" slim size="xs">
               <x-heroicon-s-plus class="size-4" /> Añadir franja
            </x-buttons.button>
         </div>
         @include('panel_single.negocio.tablas.horarios')
      </section>

      {{-- Empleados --}}
      <div class="caja border rounded-xl overflow-hidden">
         <div class="flex justify-between p-4 items-center border-b">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Empleados
               </span>

               <span class="text-xs text-gray-500">
                  Lista de empleados para este negocio
               </span>
            </div>

            {{-- Botón --}}
            <x-buttons.button command="show-modal" commandfor="modal_crear_empleado" variant="link" slim size="xs">
               <x-heroicon-s-plus class="size-4" /> Añadir empleado
            </x-buttons.button>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.negocio.tablas.empleados')
         </section>
      </div>

      {{-- Servicios --}}
      <div class="caja border rounded-xl overflow-hidden">
         <div class="flex justify-between p-4 items-center border-b">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Servicios
               </span>

               <span class="text-xs text-gray-500">
                  Lista de servicios para este negocio
               </span>
            </div>

            {{-- Botón --}}
            <x-buttons.button command="show-modal" commandfor="modal_crear_servicio" variant="link" slim size="xs">
               <x-heroicon-s-plus class="size-4" /> Añadir servicio
            </x-buttons.button>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.negocio.tablas.servicios')
         </section>
      </div>

      {{-- Reservas --}}
      <div class="caja border rounded-xl overflow-hidden">
         <div class="flex justify-between p-4 items-center border-b">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Reservas
               </span>

               <span class="text-xs text-gray-500">
                  Lista de reservas para este negocio
               </span>
            </div>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.negocio.tablas.reservas')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   @foreach ($negocio->horarios->prepend(null) as $horario)
      @php
         $formulario = 'horario_' . ($horario?->uuid ?? 'nuevo');
         $modal = 'modal_' . $formulario;
      @endphp
      <x-drawers.drawer :id="$modal" :title="$horario ? 'Editar franja' : 'Añadir franja'" anchura="md">
         <form id="{{ $formulario }}" method="POST" data-horario-form action="{{ $horario ? route('api.negocio.horario.update', [$negocio, $horario]) : route('api.negocio.horario.store', $negocio) }}" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
            @csrf
            @if ($horario)
               @method('PATCH')
            @endif
            <p class="col-span-full text-xs text-base-content/60">Elige un día de la semana o una fecha concreta.</p>
            <x-forms.select rows="lg:2 df:1" :id="$formulario . '_dia'" name="dia" size="sm" label="Día de la semana" :value="$horario?->dia" empty-option="Sin día">
               <option value="">Sin día</option>
               @foreach ($dias as $dia => $nombreDia)
                  <option value="{{ $dia }}" @selected($horario?->dia === $dia)>{{ $nombreDia }}</option>
               @endforeach
            </x-forms.select>

            <x-forms.input :id="$formulario . '_inicio'" name="franja_inicio" type="time" size="sm" label="Inicio" value="09:00" required />
            <x-forms.input :id="$formulario . '_final'" name="franja_final" type="time" size="sm" label="Fin" value="18:00" />

            <hr class="col-span-full">
            <input type="hidden" name="bloqueo" value="0">
            <x-forms.input rows="lg:2 df:1" :id="$formulario . '_fecha'" name="fecha" type="date" size="sm" label="Fecha concreta" :value="$horario?->fecha?->toDateString()" />
            <hr class="col-span-full">
            <x-forms.switch rows="lg:2 df:1" :id="$formulario . '_bloqueo'" description="Bloquea de todas las maneras la fecha o día seleccionado con esa franja." name="bloqueo" size="sm" label="Bloquear franja" :checked="$horario?->bloqueo ?? false" />
         </form>
         @slot('footer')
            <x-buttons.button type="button" color="neutral" size="sm" command="close" :commandfor="$modal">
               Cancelar
            </x-buttons.button>
            <x-buttons.button type="submit" size="sm" :form="$formulario">
               Guardar franja
            </x-buttons.button>
         @endslot
      </x-drawers.drawer>
   @endforeach

   <x-drawers.drawer id="modal_editar_negocio" title="Editar negocio" description="Actualiza la información del negocio." anchura="md">
      <form id="editar_negocio" action="{{ route('api.negocio.update', $negocio->uuid) }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         @method('PUT')
         <input type="hidden" name="negocio_id" value="{{ $negocio->uuid }}">
         <x-forms.input size="sm" rows="lg:2 df:1" name="nombre" value="{{ $negocio->nombre }}" label="Nombre" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="direccion" value="{{ $negocio->direccion }}" label="Dirección" />
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_negocio">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="editar_negocio">
            Guardar cambios
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <x-drawers.drawer id="modal_crear_servicio" title="Crear servicio" description="Registra un nuevo servicio." anchura="md">
      <form id="crear_servicio" action="{{ route('api.servicio.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <input type="hidden" name="negocio_id" value="{{ $negocio->uuid }}">
         <x-forms.input size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />
         <x-forms.input type="number" step="0.01" min="0" value="10" size="sm" rows="lg:2 df:1" name="precio_base" label="Precio" />
         <hr class="col-span-full my-2">
         <x-forms.switch size="sm" rows="lg:2 df:1" name="bloqueo_diario" label="Bloqueo diario" description="Al activarlo paraliza cualquier reserva entrante." />
         <x-forms.switch size="sm" rows="lg:2 df:1" name="visible" label="Visibilidad" description="Activa la visibilidad del servicio." />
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

   <x-drawers.drawer id="modal_crear_empleado" title="Crear empleado" description="Registra un nuevo empleado." anchura="md">
      <form id="crear_empleado" action="{{ route('api.empleado.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <input type="hidden" name="negocio_id" value="{{ $negocio->uuid }}">

         <x-forms.input size="sm" rows="lg:1 df:1" name="nombre" label="Nombre" />
         <x-forms.input size="sm" rows="lg:1 df:1" name="apellido" label="Apellido" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="email" label="Correo electrónico" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="password" label="Contraseña" />

         <x-forms.select size="sm" rows="lg:2 df:1" name="rol" label="Rol">
            <option value="empleado">Empleado</option>
            <option value="gerente">Gerente</option>
            <option value="administrador">Administrador</option>
         </x-forms.select>
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_empleado">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_empleado">
            Crear empleado
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      document.querySelectorAll('form[data-horario-form]').forEach((form) => {
         FormRequest.create(form, {
            loadingText: 'Guardando…',
            beforeSubmit() {
               const confirmacion = form.dataset.confirmacion;
               return !confirmacion || window.confirm(confirmacion);
            },
            success() {
               window.location.reload();
            },
         });
      });
   </script>

   <script type="module">
      $('button[data-servicio]').on('click', function() {
         let res = $(this).data('servicio')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#crear_empleado', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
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

   <script type="module">
      FormRequest.create('#editar_negocio', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
