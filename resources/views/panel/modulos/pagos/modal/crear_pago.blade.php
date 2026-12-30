<x-drawers.drawer anchura="md" description="Registra un nuevo pago." id="modal_crear_servicio" title="Crear pago">
   <form action="{{ route('api.pago.store') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_servicio" method="POST">
      @csrf
      <x-forms.select rows="lg:2 df:1" size="sm" name="negocio" label="Negocio">
         @foreach ($negocios as $negocio)
            <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
         @endforeach
      </x-forms.select>

      <x-forms.input placeholder="REF 01, Pago adelantado..." label="Referencia" name="referencia" rows="lg:2 df:1" size="sm" helper="Para identificar correctamente el motivo del pago." />

      <x-forms.amount-picker placeholder="10,00" type="number" value="10.00" min="0" step="0.01" label="Monto" rows="lg:2 df:1" name="monto" size="sm" />

      {{-- Campos cliente --}}

      <x-forms.input placeholder="Daniel" label="Nombre" name="cliente[nombre]" rows="lg:1 df:1" size="sm" />
      <x-forms.input placeholder="Gonzalez" label="Apellido" name="cliente[apellido]" rows="lg:1 df:1" size="sm" />
      <x-forms.input helper="Enviaremos un enlace de pago a este correo electrónico." placeholder="correo@ejemplo.com" label="Correo electrónico" name="cliente[email]" rows="lg:2 df:1" size="sm" />

   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_crear_servicio" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="crear_servicio" size="sm" type="submit">
         Crear pago
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   FormRequest.create('#crear_servicio', {
      loadingText: 'Guardando...',
      success() {
         window.location.reload();
      },
   });
</script>
