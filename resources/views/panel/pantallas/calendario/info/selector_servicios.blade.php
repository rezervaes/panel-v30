<x-forms.select size="sm" rows="lg:2 df:1" name="servicio" label="Elige un servicio">
   @foreach ($servicios as $servicio)
      <option value="{{ $servicio->uuid }}">{{ $servicio->nombre }}</option>
   @endforeach
</x-forms.select>
