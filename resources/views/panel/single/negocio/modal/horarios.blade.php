<x-drawers.drawer anchura="md" id="modal_crear_horario" title="Añadir horario">
   <form action="{{ route('api.negocio.horarios.store', $negocio->uuid) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_horario" method="POST">
      <x-forms.select rows="lg:2 df:1" label="Día de la semana" name="dia" size="sm" required>
         @foreach ($dias as $valor => $nombre)
            <option value="{{ $valor }}">{{ $nombre }}</option>
         @endforeach
      </x-forms.select>

      <x-forms.input value="09:00" rows="lg:1 df:1" label="Inicio" name="inicio" type="time" size="sm" required />
      <x-forms.input value="16:00" rows="lg:1 df:1" label="Fin" name="fin" type="time" size="sm" required />
   </form>

   @slot('footer')
      <x-buttons.button color="neutral" command="close" commandfor="modal_crear_horario" size="sm" type="button">
         Cancelar
      </x-buttons.button>
      <x-buttons.button form="crear_horario" size="sm" type="submit">
         Añadir
      </x-buttons.button>
   @endslot
</x-drawers.drawer>
