<x-drawers.drawer abrir id="modal_actualizar_reserva" title="Editar reserva" description="Modifica la fecha y el horario de la reserva." anchura="md">
   <form id="actualizar_reserva" action="{{ route('api.reserva.servicio.update', ['reserva' => $reserva->uuid]) }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
      @csrf
      @method('PUT')

      <x-forms.select size="sm" rows="lg:2 df:1" name="estado" label="Estado">
         <option value="pendiente" @selected($reserva->estado === 'pendiente')>Pendiente</option>
         <option value="confirmado" @selected($reserva->estado === 'confirmado')>Confirmado</option>
         <option value="cancelado" @selected($reserva->estado === 'cancelado')>Cancelado</option>
         <option value="terminado" @selected($reserva->estado === 'terminado')>Terminado</option>
      </x-forms.select>

      <x-forms.input value="{{ Carbon\Carbon::parse($reserva->inicio)->format('Y-m-d') }}" type="date" size="sm" rows="lg:2 df:1" id="editar_reserva_fecha" name="fecha" label="Fecha" />
      <x-forms.time-picker value="{{ Carbon\Carbon::parse($reserva->inicio)->format('H:i') }}" size="sm" rows="lg:1 df:1" id="editar_reserva_inicio" name="hora[inicio]" label="Hora inicio" />
      <x-forms.time-picker disabled value="{{ Carbon\Carbon::parse($reserva->fin)->format('H:i') }}" size="sm" rows="lg:1 df:1" id="editar_reserva_fin" name="hora[fin]" label="Hora fin" />

      <x-forms.switch size="sm" rows="lg:2 df:1" id="editar_reserva_manual" name="func_horafin" activate="hora[fin]" label="Poner horario final" description="Activa esta función si quieres poner manualmente la hora final de la reserva." />

   </form>

   @slot('footer')
      <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_actualizar_reserva">
         Cancelar
      </x-buttons.button>
      <x-buttons.button type="submit" size="sm" form="actualizar_reserva">
         Actualizar reserva
      </x-buttons.button>
   @endslot
</x-drawers.drawer>

<script type="module">
   RezervaUI.initSelects();
</script>
