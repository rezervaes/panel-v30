<x-drawers.drawer id="modal_crear_topping" title="Añadir topping" anchura="lg">
   <form id="crear_topping" method="POST" enctype="multipart/form-data" action="{{ route('api.evento.topping.store', $evento) }}"
      class="grid grid-cols-1 gap-4 lg:grid-cols-2" data-evento-form>
      @csrf
      <x-forms.select id="topping_entrada" name="entrada_id" label="Entrada" required size="sm" rows="lg:2 df:1">
         @foreach ($evento->entradas as $entrada)
            <option value="{{ $entrada->uuid }}">{{ $entrada->nombre }}</option>
         @endforeach
      </x-forms.select>
      @include('panel_single.evento.modales.campos_articulo', ['prefijo' => 'topping'])
   </form>

   @slot('footer')
      @include('panel_single.evento.modales.botones', ['formulario' => 'crear_topping', 'accion' => 'Crear topping'])
   @endslot
</x-drawers.drawer>
