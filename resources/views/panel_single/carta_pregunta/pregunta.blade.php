@extends('asset.template.panel')

@php
   $panel_name = $pregunta->label;
   $icono = 'heroicon-s-exclamation-circle';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_editar_pregunta" size="xs">
         Editar pregunta
      </x-buttons.button>
      <x-buttons.delete :url="route('api.carta.pregunta.destroy', $pregunta)"
         :redirect="route('single.carta', $pregunta->carta)"
         message="¿Eliminar esta pregunta? Se eliminarán sus opciones y se quitará de todos los artículos.">
         Eliminar pregunta
      </x-buttons.delete>
   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid lg:grid-cols-1 grid-cols-1 gap-5 overflow-y-auto p-2">

      {{-- Preguntas --}}
      <div class="caja border rounded-xl overflow-hidden">
         <div class="flex justify-between p-4 items-center border-b">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Opciones registradas
               </span>

               <span class="text-xs text-gray-500">
                  Lista de opciones registradas para esta pregunta
               </span>
            </div>

            {{-- Botón --}}
            <x-buttons.button command="show-modal" commandfor="modal_add_opcion" variant="link" slim size="xs">
               <x-heroicon-s-plus class="size-4" /> Añadir opciones
            </x-buttons.button>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.carta_pregunta.tablas.opciones')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_editar_pregunta"
      title="Editar pregunta"
      description="Modifica los datos de esta pregunta."
      anchura="md">
      <form id="editar_pregunta" action="{{ route('api.carta.pregunta.update', ['pregunta' => $pregunta->uuid]) }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         @method('PUT')

         {{-- Campo --}}
         <x-forms.input id="editar_pregunta-label" size="sm" rows="lg:2 df:1" name="label" label="Pregunta" :value="$pregunta->label" required maxlength="255" />

         {{-- Campo --}}
         <x-forms.textarea id="editar_pregunta-descripcion" size="sm" rows="lg:2 df:1" name="descripcion" label="Descripción" :value="$pregunta->descripcion" required maxlength="255" />

         {{-- Campo --}}
         <x-forms.file-input id="editar_pregunta-icono" size="sm" rows="lg:2 df:1" name="icono" label="Nuevo icono" accept="image/jpeg,image/png,image/webp" helper="Si no eliges otro archivo se conserva el icono actual." />

         {{-- Campo --}}
         <x-forms.input id="editar_pregunta-min_sel" type="number" step="1" min="0" max="20" size="sm" rows="lg:1 df:1" name="min_sel" label="Mínimo de selección" :value="$pregunta->min_sel" required />

         {{-- Campo --}}
         <x-forms.input id="editar_pregunta-max_sel" type="number" step="1" min="0" max="20" size="sm" rows="lg:1 df:1" name="max_sel" label="Máximo de selección" :value="$pregunta->max_sel" required />

      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_pregunta">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="editar_pregunta">
            Guardar pregunta
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <x-drawers.drawer
      id="modal_add_opcion"
      title="Añadir opciones"
      description="Registra varias opciones para esta pregunta."
      anchura="md">
      <form enctype="multipart/form-data" id="add_opcion_prg" action="{{ route('api.carta.pregunta-opcion.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <input type="hidden" name="pregunta_id" value="{{ $pregunta->uuid }}">

         <x-forms.repeater name="opciones" label="Opciones" add-text="Añadir otra opción"
            remove-text="Eliminar opción" :min="1" :initial="1" :max="20" size="sm" rows="lg:2 df:1">
            <x-forms.input id="add_opcion_prg-label" size="sm" rows="lg:1 df:1" name="label" label="Nombre" required maxlength="255" />
            <x-forms.input id="add_opcion_prg-precio" type="number" value="0.00" step="0.01" min="0" max="99999999.99"
               size="sm" rows="lg:1 df:1" name="precio" label="Precio" required />
            <x-forms.file-input id="add_opcion_prg-icono" size="sm" rows="lg:2 df:1" name="icono" label="Icono" accept="image/jpeg,image/png,image/webp" />
            <x-forms.switch id="add_opcion_prg-visible" size="sm" rows="lg:2 df:1" name="visible" label="Visible"
               description="Esta opción será visible para todos." />
         </x-forms.repeater>

      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_add_opcion">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="add_opcion_prg">
            Crear opciones
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
   <x-drawers.drawer id="modal_editar_opcion" title="Editar opción"
      description="Modifica los datos de la opción seleccionada." anchura="md">
      <form id="editar_opcion" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         @method('PUT')
         <x-forms.input id="editar-opcion-label" name="label" label="Nombre" size="sm" rows="lg:2 df:1" required maxlength="255" />
         <x-forms.input id="editar-opcion-precio" name="precio" label="Precio" type="number" step="0.01" min="0" max="99999999.99" size="sm" rows="lg:2 df:1" required />
         <x-forms.file-input id="editar-opcion-icono" name="icono" label="Nuevo icono" size="sm" rows="lg:2 df:1" accept="image/jpeg,image/png,image/webp" helper="Si no eliges otro archivo se conserva el icono actual." />
         <input type="hidden" name="visible" value="0">
         <x-forms.switch id="editar-opcion-visible" name="visible" label="Visible" size="sm" rows="lg:2 df:1" />
      </form>
      @slot('footer')
         <x-buttons.button type="button" command="close" commandfor="modal_editar_opcion" color="neutral" size="sm">Cancelar</x-buttons.button>
         <x-buttons.button type="submit" form="editar_opcion" size="sm">Guardar opción</x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      const optionForm = document.getElementById('editar_opcion');
      const optionDrawer = document.getElementById('modal_editar_opcion');
      const optionRequest = FormRequest.create(optionForm, {
         loadingText: 'Guardando...',
         beforeSubmit() { return optionForm.hasAttribute('action'); },
         success() { window.location.reload(); },
      });
      let optionVersion = 0;
      DetalleRequest.create(@json(route('api.carta.pregunta-opcion.show', ['opcion' => '__uuid__'])).replace('__uuid__', '{id}'), {
         scope: '#opciones-pregunta',
         loadingText: 'Cargando...',
         before(context) { context.optionVersion = ++optionVersion; },
         success(opcion, context) {
            if (context.optionVersion !== optionVersion || optionRequest.request) return;
            optionForm.reset();
            optionRequest.clearErrors();
            optionForm.action = @json(route('api.carta.pregunta-opcion.update', ['opcion' => '__uuid__'])).replace('__uuid__', encodeURIComponent(opcion.uuid));
            optionForm.elements.namedItem('label').value = opcion.label;
            optionForm.elements.namedItem('precio').value = opcion.precio;
            optionForm.querySelector('[role="switch"]').checked = Boolean(opcion.visible);
            if (!optionDrawer.open) optionDrawer.showModal();
         },
      });

      FormRequest.create('#editar_pregunta', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });

      FormRequest.create('#add_opcion_prg', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
