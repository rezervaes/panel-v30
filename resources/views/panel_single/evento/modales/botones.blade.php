<x-buttons.button type="button" size="sm" color="neutral" command="close" commandfor="modal_{{ $formulario }}">
   Cancelar
</x-buttons.button>
<x-buttons.button :form="$formulario" type="submit" size="sm">{{ $accion }}</x-buttons.button>
