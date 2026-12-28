   <x-drawers.drawer anchura="md" id="modal_crear_servicio" title="Crear servicio">
      <form action="{{ route('api.servicio.store', ['negocio' => $negocio->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_servicio" method="POST">
         @csrf
         <x-forms.input label="Nombre" name="nombre" rows="lg:1 df:1" size="sm" />
         <x-forms.input type="number" label="Precio" value="10" name="precio" min="1" max="99999" step="0.01" rows="lg:1 df:1" size="sm" />
         <x-forms.textarea label="Descripción" name="descripcion" rows="lg:2 df:1" size="sm" />
         <x-forms.input type="number" label="Duración (minutos)" value="10" name="duracion" min="1" rows="lg:2 df:1" size="sm" />

         <x-forms.file-input label="Icono" name="icono" rows="lg:2 df:1" size="sm" />
         <x-forms.file-input label="Banner" name="banner" rows="lg:2 df:1" size="sm" />
      </form>

      @slot('footer')
         <x-buttons.button color="neutral" command="close" commandfor="modal_crear_servicio" size="sm" type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="crear_servicio" size="sm" type="submit">
            Crear servicio
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
