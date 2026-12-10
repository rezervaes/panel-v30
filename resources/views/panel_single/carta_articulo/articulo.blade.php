@extends('asset.template.panel')

@php
   $panel_name = $articulo->nombre;
   $icono = 'heroicon-s-exclamation-circle';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_editar_articulo" size="xs">
         Editar artículo
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid lg:grid-cols-1 grid-cols-1 gap-5 overflow-y-auto p-2">

      {{-- Categorías --}}
      <div class="caja border rounded-xl overflow-hidden">
         <div class="flex justify-between p-4 items-center border-b">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Preguntas
               </span>

               <span class="text-xs text-gray-500">
                  Lista de preguntas inscritas en este artículo
               </span>
            </div>

            {{-- Botón --}}
            <x-buttons.button command="show-modal" commandfor="modal_add_pregunta" variant="link" slim size="xs">
               <x-heroicon-s-plus class="size-4" /> Añadir pregunta
            </x-buttons.button>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.carta_articulo.tablas.preguntas')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_editar_articulo"
      title="Editar artículo"
      description="Modifica los datos de este artículo."
      anchura="md">
      <form id="editar_articulo" action="{{ route('api.carta.articulo.update', ['articulo' => $articulo->uuid]) }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         @method('PUT')
         <x-forms.input id="editar_articulo-nombre" size="sm" rows="lg:1 df:1" name="nombre" label="Nombre" :value="$articulo->nombre" required maxlength="255" />
         <x-forms.input id="editar_articulo-precio" type="number" :value="$articulo->precio" step="0.01" min="0" max="99999999.99"
            size="sm" rows="lg:1 df:1" name="precio" label="Precio" required />
         <x-forms.textarea id="editar_articulo-descripcion" size="sm" rows="lg:2 df:1" name="descripcion" label="Descripción" :value="$articulo->descripcion" required maxlength="255" />
         <x-forms.file-input id="editar_articulo-icono" size="sm" rows="lg:2 df:1" name="icono" label="Nuevo icono" accept="image/jpeg,image/png,image/webp"
            helper="Si no eliges otro archivo se conserva el icono actual." />
         <input type="hidden" name="visible" value="0">
         <x-forms.switch id="editar_articulo-visible" size="sm" rows="lg:2 df:1" name="visible" label="Visible" :checked="$articulo->visible"
            description="Este artículo será visible en la carta." />

      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_articulo">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="editar_articulo">
            Guardar artículo
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <x-drawers.drawer
      id="modal_add_pregunta"
      title="Añadir preguntas"
      description="Selecciona las preguntas que quieres asociar al artículo."
      anchura="md">
      <form id="add_pregunta" action="{{ route('api.carta.articulo-pregunta.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <input type="hidden" name="articulo_id" value="{{ $articulo->uuid }}">
         <div data-form-field="preguntas" class="col-span-full space-y-3">
            @if ($preguntasDisponibles->isNotEmpty())
               <p class="text-xs text-gray-500">Marca las preguntas que quieres añadir al artículo.</p>
               <ul aria-label="Preguntas disponibles" class="divide-y divide-base-300 overflow-hidden rounded-xl border border-base-300 bg-base-100">
                  @foreach ($preguntasDisponibles as $pregunta)
                     <li class="p-4 transition-colors hover:bg-base-200/60 has-[:checked]:bg-primary/5">
                        <x-forms.checkbox :id="'pregunta-'.$pregunta->uuid" :value="$pregunta->uuid"
                           size="md" name="preguntas[]" :label="$pregunta->label" :description="$pregunta->descripcion" />
                     </li>
                  @endforeach
               </ul>
            @else
               <div class="rounded-xl border border-dashed border-base-300 p-5 text-center">
                  <p class="text-sm text-gray-500">No hay preguntas pendientes de añadir.</p>
               </div>
            @endif
            <p data-form-error aria-hidden="true" class="hidden text-sm text-error"></p>
         </div>

      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_add_pregunta">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="add_pregunta" :disabled="$preguntasDisponibles->isEmpty()">
            Añadir preguntas
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#add_pregunta', {
         loadingText: 'Guardando...',
         success() { window.location.reload(); },
      });

      FormRequest.create('#editar_articulo', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
