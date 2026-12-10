<x-drawers.drawer id="modal_editar_evento" title="Editar evento" anchura="lg">
   <form id="editar_evento" method="POST" enctype="multipart/form-data" action="{{ route('api.evento.update', $evento) }}"
      class="grid grid-cols-1 gap-4 lg:grid-cols-2" data-evento-form>
      @csrf
      @method('PATCH')

      <x-forms.input id="evento_nombre" name="nombre" label="Nombre" :value="$evento->nombre" maxlength="255" required size="sm" rows="lg:2 df:1" />
      <x-forms.textarea id="evento_descripcion" name="descripcion" label="Descripción" :value="$evento->descripcion" maxlength="255" size="sm" rows="lg:2 df:1" />
      <x-forms.input id="evento_direccion" name="direccion" label="Dirección" :value="$evento->direccion" maxlength="255" required size="sm" />
      <x-forms.input id="evento_ciudad" name="ciudad" label="Ciudad" :value="$evento->ciudad" maxlength="255" required size="sm" />
      <x-forms.input id="evento_fecha" name="fecha" label="Fecha y hora" type="datetime-local" :value="$evento->fecha->format('Y-m-d\TH:i:s')" step="1" required size="sm" rows="lg:2 df:1" />
      <x-forms.file-input id="evento_banner" name="banner" label="Banner" accept="image/jpeg,image/png,image/webp" size="sm" rows="lg:2 df:1" />

      <input type="hidden" name="visible" value="0">
      <x-forms.switch id="evento_visible" name="visible" label="Visible" :checked="$evento->visible" size="sm" rows="lg:2 df:1" />
      <input type="hidden" name="pago_online" value="0">
      <x-forms.switch id="evento_pago_online" name="pago_online" label="Pago en línea" :checked="$evento->pago_online" size="sm" />
      <input type="hidden" name="pago_manual" value="0">
      <x-forms.switch id="evento_pago_manual" name="pago_manual" label="Pago manual" :checked="$evento->pago_manual" size="sm" />
   </form>

   @slot('footer')
      @include('panel_single.evento.modales.botones', ['formulario' => 'editar_evento', 'accion' => 'Guardar cambios'])
   @endslot
</x-drawers.drawer>
