<x-drawers.drawer anchura="md" description="Registra un nuevo servicio." id="modal_crear_servicio" title="Crear servicio">
   <form action="{{ route('api.servicio.store') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_servicio" method="POST">
      @csrf
      <x-forms.select rows="lg:2 df:1" size="sm" name="negocio" label="Negocio">
         @foreach ($negocios as $negocio)
            <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
         @endforeach
      </x-forms.select>

      <x-forms.input placeholder="Servicio, corte de pelo, cita previa..." label="Nombre" name="nombre" rows="lg:2 df:1" size="sm" />
      <x-forms.textarea placeholder="Ayuda a tus clientes a entender de qué trata tu servicio con una descripción breve y detallada." label="Dirección" name="direccion" rows="lg:2 df:1" size="sm" />
      <x-forms.input placeholder="Pon un precio a tu servicio" type="number" value="10.00" min="0" step="0.01" label="Precio" rows="lg:2 df:1" name="precio" size="sm" />

      <x-forms.input placeholder="Duración en minutos" type="number" value="10" min="0" step="1" label="Duración" rows="lg:2 df:1" name="duracion" size="sm" />

      <x-forms.file-input label="Icono" accept="image/jpeg,image/png" rows="lg:2 df:1" name="icono" size="sm" />
      <x-forms.file-input label="Banner" accept="image/jpeg,image/png" rows="lg:2 df:1" name="banner" size="sm" />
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
