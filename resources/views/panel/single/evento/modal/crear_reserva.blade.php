<x-drawers.drawer anchura="md" description="Registra una reserva de entradas para un cliente." id="modal_crear_reserva" title="Crear reserva">
   <form select-entrada action="{{ route('api.evento.reserva.store', ['evento' => $evento->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_reserva" method="POST" enctype="multipart/form-data">
      @csrf

      <hr class="col-span-full my-2">
      <x-forms.input name="cliente[nombre]" label="Nombre" rows="lg:1 df:1" size="sm" />
      <x-forms.input name="cliente[apellido]" label="Apellido" rows="lg:1 df:1" size="sm" />
      <x-forms.input name="cliente[email]" label="Correo electrónico" helper="Le enviaremos un correo electrónico con las entradas." rows="lg:2 df:1" size="sm" />
   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_crear_reserva" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="crear_reserva" size="sm" type="submit">
         Crear reserva
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   FormRequest.create('#crear_reserva', {
      loadingText: 'Guardando...',
      success() {
         window.location.reload();
      },
   });

   let loader = document.getElementById('tmp_loader_circle');

   ApiRequest.get('/api/v1/evento/' + "{{ $evento->uuid }}", {
      data: {
         'query': 'entradas'
      },
      before(res) {
         $('form[select-entrada]').prepend(loader.content.cloneNode(true));
      },
      success(res) {
         $('form[select-entrada]').prepend(res.entradas)
         $('div[loader]').remove()
         RezervaUI.initSelects();
      },
      error() {
         $('form[select-entrada]').prepend('Ha ocurrido un error al cargar las entradas.');
      }
   })
</script>
