   <x-drawers.drawer anchura="md" id="modal_actualizar_negocio" title="Editar negocio">
      <form action="{{ route('api.negocio.update', ['negocio' => $negocio->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="editar_negocio" method="POST" enctype="multipart/form-data">
         @csrf
         @method('PUT')
         <x-forms.input label="Nombre" :value="$negocio->nombre" name="nombre" rows="lg:2 df:1" size="sm" />
         <x-forms.input label="Dirección" :value="$negocio->direccion" name="direccion" rows="lg:2 df:1" size="sm" />
         <x-forms.input label="Código postal" :value="$negocio->c_postal" name="c_postal" size="sm" />
         <x-forms.input label="Ciudad" :value="$negocio->ciudad" name="ciudad" size="sm" />

         <x-forms.file-input label="Icono" accept="image/jpeg,image/png" rows="lg:2 df:1" name="icono" size="sm" />
         <x-forms.file-input label="Banner" accept="image/jpeg,image/png" rows="lg:2 df:1" name="banner" size="sm" />
      </form>

      @slot('footer')
         <x-buttons.button color="neutral" command="close" commandfor="modal_actualizar_negocio" size="sm" type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="editar_negocio" size="sm" type="submit">
            Actualizar
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
