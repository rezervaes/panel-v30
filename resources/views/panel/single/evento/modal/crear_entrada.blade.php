<x-drawers.drawer anchura="md" description="Registra un nuevo evento." id="modal_crear_entrada" title="Crear entrada">
   <form action="{{ route('api.evento.entrada.store', ['evento' => $evento->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_entrada" method="POST" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="visible" value="0">
      <x-forms.switch name="visible" description="Activa la entrada para que cualquier persona pueda verlo publicamente." label="Activar entrada" rows="lg:2 df:1" size="sm" />
      <hr class="col-span-full my-2">

      <input type="hidden" name="stockable" value="0">
      <x-forms.switch name="stockable" activate="stock" description="Si esta entrada tiene un número limitado de stock o pases." label="Limitar venta" rows="lg:2 df:1" size="sm" />
      <x-forms.input name="stock" disabled label="Número de stock" value="100" placeholder="1000" rows="lg:2 df:1" size="sm" />

      <hr class="col-span-full my-2">

      <x-forms.input name="nombre" label="Nombre" placeholder="Taller de cerámica" maxlength="255" rows="lg:2 df:1" size="sm" />
      <x-forms.textarea name="descripcion" label="Descripción" placeholder="¿En qué consiste el evento?" maxlength="255" helper="Máximo 255 caracteres." rows="lg:2 df:1" size="sm" />
      <x-forms.input value="10" type="number" min="0" max="1000" step="0.01" name="precio" label="Precio de entrada" placeholder="Precio de la entrada" rows="lg:2 df:1" size="sm" />
      <hr class="col-span-full my-2">
      <x-forms.file-input label="Icono (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="icono" size="sm" helper="JPG o PNG, hasta 5 MB." />
      <x-forms.file-input label="Banner (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="banner" size="sm" helper="JPG o PNG, hasta 5 MB." />
   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_crear_entrada" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="crear_entrada" size="sm" type="submit">
         Crear entrada
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   FormRequest.create('#crear_entrada', {
      loadingText: 'Guardando...',
      success() {
         window.location.reload();
      },
   });
</script>
