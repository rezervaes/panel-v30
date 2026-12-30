<x-drawers.drawer anchura="md" description="Registra un nuevo evento." id="modal_crear_evento" title="Crear evento">
   <form action="{{ route('api.evento.store') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_evento" method="POST" enctype="multipart/form-data">
      @csrf
      <x-forms.select rows="lg:2 df:1" size="sm" name="negocio" label="Negocio">
         @foreach ($negocios as $negocio)
            <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
         @endforeach
      </x-forms.select>

      <x-forms.input name="nombre" label="Nombre del evento" placeholder="Taller de cerámica" maxlength="255" rows="lg:2 df:1" size="sm" />
      <x-forms.textarea name="descripcion" label="Descripción" placeholder="¿En qué consiste el evento?" maxlength="255" helper="Máximo 255 caracteres." rows="lg:2 df:1" size="sm" />
      <x-forms.input name="lugar" label="Lugar" placeholder="Sala o dirección del evento" maxlength="255" rows="lg:2 df:1" size="sm" />
      <x-forms.input type="date" name="fecha" label="Fecha" size="sm" />
      <x-forms.time-picker name="hora" label="Hora de inicio" size="sm" />

      <x-forms.file-input label="Icono (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="icono" size="sm" helper="JPG o PNG, hasta 5 MB." />
      <x-forms.file-input label="Banner (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="banner" size="sm" helper="JPG o PNG, hasta 5 MB." />
      <x-forms.switch name="estado" description="Activa el evento para que cualquier persona pueda verlo publicamente." label="Activar evento" rows="lg:2 df:1" size="sm" />
   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_crear_evento" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="crear_evento" size="sm" type="submit">
         Crear evento
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   FormRequest.create('#modal_crear_evento', {
      loadingText: 'Guardando...',
      success() {
         window.location.reload();
      },
   });
</script>
