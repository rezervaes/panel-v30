@extends('asset.template.panel')

@php
   $panel_name = $carta->nombre;
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :icono="$icono ?? null" :title="$panel_name">

   </x-section-header>
@endsection

@section('contenido')
   <section class="mx-auto grid max-w-5xl grid-cols-1 gap-7 lg:grid-cols-1">

      {{-- Categorías --}}
      <div class="caja overflow-hidden rounded-xl border">
         <div class="flex items-center justify-between border-b p-4">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Categorías
               </span>

               <span class="text-xs text-gray-500">
                  Lista de categorías para esta carta
               </span>
            </div>

            {{-- Botón --}}
            <x-buttons.button command="show-modal"
               commandfor="modal_crear_categoria"
               size="xs"
               slim
               variant="link">
               <x-heroicon-s-plus class="size-4" /> Añadir categoría
            </x-buttons.button>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.carta.tablas.categorias')
         </section>
      </div>

      {{-- Preguntas --}}
      <div class="caja overflow-hidden rounded-xl border">
         <div class="flex items-center justify-between border-b p-4">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Lote de preguntas
               </span>

               <span class="text-xs text-gray-500">
                  Lista de preguntas que se usan en los distintos articulos
               </span>
            </div>

            {{-- Botón --}}
            <x-buttons.button command="show-modal"
               commandfor="modal_crear_pregunta"
               size="xs"
               slim
               variant="link">
               <x-heroicon-s-plus class="size-4" /> Añadir pregunta
            </x-buttons.button>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.carta.tablas.preguntas')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer anchura="md"
      description="Registra una nueva categoría en esta carta."
      id="modal_crear_categoria"
      title="Crear categoría">
      <form action="{{ route('api.carta.categoria.store') }}"
         class="grid grid-cols-1 gap-4 lg:grid-cols-2"
         id="crear_categoria"
         method="POST">
         @csrf
         <input name="carta_id" type="hidden" value="{{ $carta->uuid }}">

         {{-- Campo --}}
         <x-forms.input id="crear_categoria-nombre"
            label="Nombre"
            maxlength="255"
            name="nombre"
            required
            rows="lg:2 df:1"
            size="sm" />

      </form>

      @slot('footer')
         <x-buttons.button color="neutral"
            command="close"
            commandfor="modal_crear_categoria"
            size="sm"
            type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="crear_categoria" size="sm" type="submit">
            Crear categoría
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <x-drawers.drawer anchura="md"
      description="Registra un nuevo artículo en una categoría de esta carta."
      id="modal_crear_articulo"
      title="Crear artículo">
      <form action="{{ route('api.carta.articulo.store') }}"
         class="grid grid-cols-1 gap-4 lg:grid-cols-2"
         enctype="multipart/form-data"
         id="crear_articulo"
         method="POST">
         @csrf

         {{-- Campo --}}
         <x-forms.select :disabled="$carta->categorias->isEmpty()"
            :placeholder="$carta->categorias->isEmpty() ? 'No hay categorías disponibles' : 'Selecciona una categoría...'"
            emptyOption
            id="crear_articulo-categoria_id"
            label="Categoría"
            name="categoria_id"
            required
            rows="lg:2 df:1"
            size="sm">
            @forelse ($carta->categorias as $categoria)
               <option value="{{ $categoria->uuid }}">{{ $categoria->nombre }}</option>
            @empty
               <option disabled selected value="">No hay categorías disponibles</option>
            @endforelse
         </x-forms.select>

         {{-- Campo --}}
         <x-forms.input id="crear_articulo-nombre"
            label="Nombre"
            maxlength="255"
            name="nombre"
            required
            rows="lg:1 df:1"
            size="sm" />

         {{-- Campo --}}
         <x-forms.input id="crear_articulo-precio"
            label="Precio"
            max="99999999.99"
            min="0"
            name="precio"
            rows="lg:1 df:1"
            size="sm"
            step="0.01"
            type="number"
            value="0.00" />

         {{-- Campo --}}
         <x-forms.textarea id="crear_articulo-descripcion"
            label="Descripción"
            maxlength="255"
            name="descripcion"
            required
            rows="lg:2 df:1"
            size="sm" />

         {{-- Campo --}}
         <x-forms.file-input accept="image/jpeg,image/png,image/webp"
            id="crear_articulo-icono"
            label="Icono"
            name="icono"
            rows="lg:2 df:1"
            size="sm" />

         <input name="visible" type="hidden" value="0">
         <div class="col-span-full my-3">
            <x-forms.switch description="Este artículo será visible en la carta."
               id="crear_articulo-visible"
               label="Visible"
               name="visible"
               rows="lg:2 df:1"
               size="sm" />
         </div>
      </form>

      @slot('footer')
         <x-buttons.button color="neutral"
            command="close"
            commandfor="modal_crear_articulo"
            size="sm"
            type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button :disabled="$carta->categorias->isEmpty()"
            form="crear_articulo"
            size="sm"
            type="submit">
            Crear artículo
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <x-drawers.drawer anchura="md"
      description="Registra una nueva pregunta y sus opciones para esta carta."
      id="modal_crear_pregunta"
      title="Crear pregunta">
      <form action="{{ route('api.carta.pregunta.store') }}"
         class="grid grid-cols-1 gap-4 lg:grid-cols-2"
         enctype="multipart/form-data"
         id="crear_pregunta"
         method="POST">
         @csrf
         <input name="carta_id" type="hidden" value="{{ $carta->uuid }}">

         {{-- Campo --}}
         <x-forms.input id="crear_pregunta-label"
            label="Pregunta"
            maxlength="255"
            name="label"
            required
            rows="lg:2 df:1"
            size="sm" />

         {{-- Campo --}}
         <x-forms.textarea id="crear_pregunta-descripcion"
            label="Descripción"
            maxlength="255"
            name="descripcion"
            required
            rows="lg:2 df:1"
            size="sm" />

         {{-- Campo --}}
         <x-forms.input id="crear_pregunta-min_sel"
            label="Mínimo de selección"
            max="20"
            min="0"
            name="min_sel"
            rows="lg:1 df:1"
            size="sm"
            step="1"
            type="number"
            value="0" />

         {{-- Campo --}}
         <x-forms.input id="crear_pregunta-max_sel"
            label="Máximo de selección"
            max="20"
            min="0"
            name="max_sel"
            rows="lg:1 df:1"
            size="sm"
            step="1"
            type="number"
            value="0" />

         {{-- Campo --}}
         <x-forms.file-input accept="image/jpeg,image/png,image/webp"
            id="crear_pregunta-icono"
            label="Icono"
            name="icono"
            rows="lg:2 df:1"
            size="sm" />

         <hr class="col-span-full my-3">

         <x-forms.repeater :initial="1"
            :max="20"
            add-text="Añadir otra opción"
            class="col-span-1 grid gap-2 lg:col-span-2"
            label="Opciones"
            name="opciones"
            remove-text="Eliminar opción"
            rows="lg:2 df:1"
            size="sm">

            <x-forms.input id="crear_pregunta-opcion-label"
               label="Nombre"
               maxlength="255"
               name="label"
               required
               rows="lg:1 df:1"
               size="sm" />

            <x-forms.input id="crear_pregunta-opcion-precio"
               label="Precio"
               max="99999999.99"
               min="0"
               name="precio"
               required
               rows="lg:1 df:1"
               size="sm"
               step="0.01"
               type="number"
               value="0.00" />

            <x-forms.file-input accept="image/jpeg,image/png,image/webp"
               id="crear_pregunta-opcion-icono"
               label="Icono"
               name="icono"
               rows="lg:2 df:1"
               size="sm" />

            <hr class="col-span-full">

            <x-forms.switch description="Esta opción será visible para todos."
               id="crear_pregunta-opcion-visible"
               label="Visible"
               name="visible"
               rows="lg:2 df:1" />
         </x-forms.repeater>
      </form>

      @slot('footer')
         <x-buttons.button color="neutral"
            command="close"
            commandfor="modal_crear_pregunta"
            size="sm"
            type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="crear_pregunta" size="sm" type="submit">
            Crear pregunta
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#crear_categoria', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });

      FormRequest.create('#crear_articulo', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });

      FormRequest.create('#crear_pregunta', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
