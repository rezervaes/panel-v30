<x-drawers.drawer abrir anchura="md" description="Información sobre la entrada" id="modal_act_entrada" title="Actualizar entrada">
   <form action="{{ route('api.evento.entrada.update', ['entrada' => $entrada->uuid, 'evento' => $entrada->evento->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="act_entrada" method="PUT" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="visible" value="0">
      <x-forms.switch :checked="$entrada->visible" name="visible" description="Activa la entrada para que cualquier persona pueda verlo publicamente." label="Activar entrada" rows="lg:2 df:1" size="sm" />
      <hr class="col-span-full my-2">

      <input type="hidden" name="stockable" value="0">
      <x-forms.switch :checked="$entrada->stockable" name="stockable" activate="stock" description="Si esta entrada tiene un número limitado de stock o pases." label="Limitar venta" rows="lg:2 df:1" size="sm" />
      <x-forms.input :value="$entrada->stock" name="stock" :value="$entrada->stock" :disabled="!$entrada->stockable" label="Número de stock" placeholder="1000" rows="lg:2 df:1" size="sm" />

         <hr class="col-span-full my-2">
         <x-forms.input :value="$entrada->nombre" name="nombre" label="Nombre" placeholder="Taller de cerámica" maxlength="255" rows="lg:2 df:1" size="sm" />
         <x-forms.textarea :value="$entrada->descripcion" name="descripcion" label="Descripción" placeholder="¿En qué consiste el evento?" maxlength="255" helper="Máximo 255 caracteres." rows="lg:2 df:1" size="sm" />
         <x-forms.input :value="$entrada->precio" type="number" min="0" max="1000" step="0.01" name="precio" label="Precio de entrada" placeholder="Precio de la entrada" rows="lg:2 df:1" size="sm" />
         <hr class="col-span-full my-2">
         <x-forms.file-input label="Icono (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="icono" size="sm" helper="JPG o PNG, hasta 5 MB." />
         <x-forms.file-input label="Banner (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="banner" size="sm" helper="JPG o PNG, hasta 5 MB." />
   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_act_entrada" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="act_entrada" size="sm" type="submit">
         Actualizar entrada
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   FormRequest.create('#act_entrada', {
      loadingText: 'Guardando...',
      success() {
         window.location.reload();
      },
   });
</script>
