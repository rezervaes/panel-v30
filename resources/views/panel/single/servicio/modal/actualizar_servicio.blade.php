   <x-drawers.drawer anchura="md" id="modal_actualizar_servicio" title="Editar servicio">
      <form action="{{ route('api.servicio.update', ['servicio' => $servicio->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="editar_negocio" method="POST" enctype="multipart/form-data">
         @csrf
         @method('PUT')
         <x-forms.input label="Nombre" :value="$servicio->nombre" name="nombre" rows="lg:2 df:1" size="sm" />
         <x-forms.textarea label="Descripción" :value="$servicio->descripcion" name="direccion" rows="lg:2 df:1" size="sm" />
         <x-forms.input type="number" min="0" step="0.01" label="Precio" :value="$servicio->precio" rows="lg:2 df:1" name="precio" size="sm" />
         <x-forms.input placeholder="Duración en minutos" type="number" :value="$servicio->duracion" min="0" step="1" label="Duración" rows="lg:2 df:1" name="duracion" size="sm" />

         <x-forms.file-input label="Icono" accept="image/jpeg,image/png" rows="lg:2 df:1" name="icono" size="sm" />
         <x-forms.file-input label="Banner" accept="image/jpeg,image/png" rows="lg:2 df:1" name="banner" size="sm" />
      </form>

      @slot('footer')
         <x-buttons.button color="neutral" command="close" commandfor="modal_actualizar_servicio" size="sm" type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="editar_negocio" size="sm" type="submit">
            Actualizar
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
