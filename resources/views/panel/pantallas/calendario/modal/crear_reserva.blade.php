<x-drawers.drawer id="modal_crear_reserva" title="Crear reserva" description="Crea una nueva reserva para tu negocio" anchura="md">
   <form id="crear_reserva" action="{{ route('api.reserva.servicio.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
      @csrf
      {{-- Select --}}
      <x-forms.select size="sm" rows="lg:2 df:1" name="negocio" label="Negocio">
         @foreach ($negocios as $negocio)
            <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
         @endforeach
      </x-forms.select>

      {{-- Select --}}
      <div class="col-span-full" select-servicio>

      </div>

      <hr class="col-span-full my-2">

      <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" placeholder="Daniel" />
      <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" placeholder="Gonzalez" />
      <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[email]" label="Correo electrónico" placeholder="cliente@ejemplo.com" />

      <hr class="col-span-full my-2">

      <x-forms.input value="{{ Carbon\Carbon::now()->format('Y-m-d') }}" type="date" size="sm" rows="lg:2 df:1" name="fecha" label="Fecha" />
      <x-forms.time-picker value="10:00" size="sm" rows="lg:1 df:1" name="hora[inicio]" label="Hora inicio" />
      <x-forms.time-picker disabled size="sm" rows="lg:1 df:1" name="hora[fin]" label="Hora fin" />

      <x-forms.switch size="sm" rows="lg:2 df:1" name="func_horafin" activate="hora[fin]" label="Poner horario final" description="Activa esta función si quieres poner manualmente la hora final de la reserva." />

   </form>

   @slot('footer')
      <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_reserva">
         Cancelar
      </x-buttons.button>
      <x-buttons.button type="submit" size="sm" form="crear_reserva">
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
</script>

<script type="module">
   let loader = document.getElementById('tmp_loader_circle');

   $('select[name=negocio]').on('change', function() {
      let negocio = $(this).val();
      servicios_func(negocio)
   });

   servicios_func($('select[name=negocio]').val())

   function servicios_func(negocio) {
      ApiRequest.get('/api/v1/negocio/' + negocio, {
         data: {
            'query': 'servicios'
         },
         before(res) {
            $('div[select-servicio]').empty().append(loader.content.cloneNode(true));
         },
         success(res) {
            $('div[select-servicio]').empty().append(res.servicios)
            RezervaUI.initSelects();
         }
      })
   }
</script>
