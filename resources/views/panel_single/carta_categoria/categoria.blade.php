@extends('asset.template.panel')

@php
   $panel_name = $categoria->nombre;
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono">
      <x-buttons.button command="show-modal" commandfor="modal_editar_categoria" size="xs">
         Editar categoría
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid grid-cols-1 gap-5 p-2">
      <div class="caja border rounded-xl overflow-hidden">
         <div class="flex justify-between p-4 items-center border-b gap-3">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">Artículos</span>
               <span class="text-xs text-gray-500">Lista de artículos registrados en esta categoría</span>
            </div>
            <x-buttons.button command="show-modal" commandfor="modal_crear_articulo" variant="link" slim size="xs">
               <x-heroicon-s-plus class="size-4" /> Añadir artículo
            </x-buttons.button>
         </div>
         <section class="overflow-x-auto">
            @include('panel_single.carta_categoria.tablas.articulos')
         </section>
      </div>
   </section>
@endsection

@section('modales')
   <x-drawers.drawer id="modal_editar_categoria" title="Editar categoría"
      description="Modifica el nombre de esta categoría." anchura="md">
      <form id="editar_categoria" action="{{ route('api.carta.categoria.update', $categoria) }}" method="POST" class="grid grid-cols-1 gap-4">
         @csrf
         @method('PUT')
         <x-forms.input id="editar_categoria-nombre" name="nombre" label="Nombre" :value="$categoria->nombre" size="sm" required maxlength="255" />
      </form>
      @slot('footer')
         <x-buttons.button type="button" command="close" commandfor="modal_editar_categoria" color="neutral" size="sm">Cancelar</x-buttons.button>
         <x-buttons.button type="submit" form="editar_categoria" size="sm">Guardar categoría</x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <x-drawers.drawer id="modal_crear_articulo" title="Crear artículo"
      description="Registra un nuevo artículo en esta categoría." anchura="md">
      <form id="crear_articulo" action="{{ route('api.carta.articulo.store') }}" method="POST"
         enctype="multipart/form-data" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <input type="hidden" name="categoria_id" value="{{ $categoria->uuid }}">
         <x-forms.input id="crear_articulo-nombre" name="nombre" label="Nombre" size="sm" rows="lg:1 df:1" required maxlength="255" />
         <x-forms.input id="crear_articulo-precio" name="precio" label="Precio" type="number" value="0.00" step="0.01" min="0" max="99999999.99" size="sm" rows="lg:1 df:1" required />
         <x-forms.textarea id="crear_articulo-descripcion" name="descripcion" label="Descripción" size="sm" rows="lg:2 df:1" required maxlength="255" />
         <x-forms.file-input id="crear_articulo-icono" name="icono" label="Icono" size="sm" rows="lg:2 df:1" accept="image/jpeg,image/png,image/webp" />
         <input type="hidden" name="visible" value="0">
         <x-forms.switch id="crear_articulo-visible" name="visible" label="Visible" description="Este artículo será visible en la carta." size="sm" rows="lg:2 df:1" />
      </form>
      @slot('footer')
         <x-buttons.button type="button" command="close" commandfor="modal_crear_articulo" color="neutral" size="sm">Cancelar</x-buttons.button>
         <x-buttons.button type="submit" form="crear_articulo" size="sm">Crear artículo</x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      ['#editar_categoria', '#crear_articulo'].forEach((form) => {
         FormRequest.create(form, {
            loadingText: 'Guardando...',
            success() {
               window.location.reload();
            },
         });
      });
   </script>
@endsection
