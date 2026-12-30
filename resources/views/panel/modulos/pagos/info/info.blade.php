<x-drawers.drawer abrir anchura="md" description="Consulta los datos de pago {{ $pago->uuid }}" id="modal_actualizar_pago" title="Información de pago">
   <form action="{{ route('api.pago.update', ['pago' => $pago->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="actualizar_pago" method="POST">
      @csrf
      @method('PUT')

      <x-forms.input :value="$pago->referencia" placeholder="REF 01, Pago adelantado..." label="Referencia" name="referencia" rows="lg:2 df:1" size="sm" helper="Para identificar correctamente el motivo del pago." />

      <x-forms.amount-picker disabled :value="$pago->monto" placeholder="10,00" type="number" value="10.00" min="0" step="0.01" label="Monto" rows="lg:2 df:1" name="monto" size="sm" />

      {{-- Campos cliente --}}

      <x-forms.input :value="$pago->cliente['nombre']" placeholder="Daniel" label="Nombre" name="cliente[nombre]" rows="lg:1 df:1" size="sm" />
      <x-forms.input :value="$pago->cliente['apellido']" placeholder="Gonzalez" label="Apellido" name="cliente[apellido]" rows="lg:1 df:1" size="sm" />
      <x-forms.input disabled :value="$pago->cliente['email']" helper="Enviaremos un enlace de pago a este correo electrónico." placeholder="correo@ejemplo.com" label="Correo electrónico" name="cliente[email]" rows="lg:2 df:1" size="sm" />

      <x-forms.clipboard :value="$pago->checkout['url']" label="URL del pago" rows="lg:2 df:1" size="sm" />
   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_actualizar_pago" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="actualizar_pago" size="sm" type="submit">
         Actualizar pago
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   FormRequest.create('#actualizar_pago', {
      loadingText: 'Guardando...',
      success() {
         window.location.reload();
      },
   });
</script>
