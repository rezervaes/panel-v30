<x-drawers.drawer id="modal_crear_reserva" title="Añadir reserva" description="Registra una reserva manual con el pago pendiente." anchura="lg">
   <form id="crear_reserva" method="POST" action="{{ route('api.evento.reserva.store', $evento) }}"
      class="grid grid-cols-1 gap-4 lg:grid-cols-2" data-evento-form>
      @csrf
      <input type="hidden" name="checkout[estado]" value="pendiente">

      <x-forms.input id="reserva_codigo" name="codigo" label="Código de reserva" :value="(string) \Illuminate\Support\Str::ulid()" maxlength="255" required size="sm" rows="lg:2 df:1" />
      <x-forms.input id="reserva_nombre" name="cliente[nombre]" label="Nombre" autocomplete="given-name" required size="sm" />
      <x-forms.input id="reserva_apellido" name="cliente[apellido]" label="Apellidos" autocomplete="family-name" size="sm" />
      <x-forms.input id="reserva_email" name="cliente[email]" label="Correo electrónico" type="email" autocomplete="email" size="sm" />
      <x-forms.input id="reserva_telefono" name="cliente[telefono]" label="Teléfono" type="tel" autocomplete="tel" size="sm" />

      <x-forms.select id="reserva_entrada" name="pedido[entrada_uuid]" label="Entrada" required size="sm">
         @foreach ($evento->entradas as $entrada)
            <option value="{{ $entrada->uuid }}">{{ $entrada->nombre }}</option>
         @endforeach
      </x-forms.select>
      <x-forms.input id="reserva_cantidad" name="pedido[cantidad]" label="Cantidad" type="number" min="1" step="1" value="1" required size="sm" />
   </form>

   @slot('footer')
      @include('panel_single.evento.modales.botones', ['formulario' => 'crear_reserva', 'accion' => 'Crear reserva'])
   @endslot
</x-drawers.drawer>
