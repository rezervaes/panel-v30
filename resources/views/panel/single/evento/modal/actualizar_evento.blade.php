<x-drawers.drawer anchura="md" description="Registra un nuevo evento." id="modal_actualizar_evento" title="Actualizar evento">
   <form action="{{ route('api.evento.update', ['evento' => $evento->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="actualizar_evento" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <input type="hidden" name="estado" value="0">
      <x-forms.switch name="estado" :checked="$evento->estado" description="Activa el evento para que cualquier persona pueda verlo publicamente." label="Activar evento" rows="lg:2 df:1" size="sm" />

      <hr class="col-span-full my-2">

      <x-forms.input :value="$evento->nombre" name="nombre" label="Nombre del evento" placeholder="Taller de cerámica" maxlength="255" rows="lg:2 df:1" size="sm" />
      <x-forms.textarea :value="$evento->descripcion" name="descripcion" label="Descripción" placeholder="¿En qué consiste el evento?" maxlength="255" helper="Máximo 255 caracteres." rows="lg:2 df:1" size="sm" />

      <hr class="col-span-full my-2">

      <x-forms.input :value="$evento->lugar" name="lugar" label="Lugar" placeholder="Sala o dirección del evento" maxlength="255" rows="lg:2 df:1" size="sm" />
      <x-forms.input :value="Carbon\Carbon::parse($evento->fecha)->format('Y-m-d')" type="date" name="fecha" label="Fecha" size="sm" />
      <x-forms.time-picker :value="Carbon\Carbon::parse($evento->fecha)->format('H:i')" name="hora" label="Hora de inicio" size="sm" />

      <hr class="col-span-full my-2">

      <x-forms.file-input label="Icono (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="icono" size="sm" helper="JPG o PNG, hasta 5 MB." />
      <x-forms.file-input label="Banner (opcional)" accept="image/jpeg,image/png" rows="lg:2 df:1" name="banner" size="sm" helper="JPG o PNG, hasta 5 MB." />
   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_actualizar_evento" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="actualizar_evento" size="sm" type="submit">
         Actualizar evento
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   FormRequest.create('#actualizar_evento', {
      loadingText: 'Guardando...',
      success() {
         window.location.reload();
      },
   });
</script>
