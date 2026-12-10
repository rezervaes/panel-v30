<x-drawers.drawer id="modal_crear_entrada" title="Añadir entrada" anchura="lg">
   <form id="crear_entrada" method="POST" enctype="multipart/form-data" action="{{ route('api.evento.entrada.store', $evento) }}"
      class="grid grid-cols-1 gap-4 lg:grid-cols-2" data-evento-form>
      @csrf
      @include('panel_single.evento.modales.campos_articulo', ['prefijo' => 'entrada'])
   </form>

   @slot('footer')
      @include('panel_single.evento.modales.botones', ['formulario' => 'crear_entrada', 'accion' => 'Crear entrada'])
   @endslot
</x-drawers.drawer>
