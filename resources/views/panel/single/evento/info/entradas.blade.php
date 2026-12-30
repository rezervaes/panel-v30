<x-forms.select size="sm" rows="lg:2 df:1" name="entrada" label="Elige un entrada">
   @foreach ($entradas as $entrada)
      <option value="{{ $entrada->uuid }}">{{ $entrada->nombre }}</option>
   @endforeach
</x-forms.select>

<x-forms.input value="1" type="number" min="1" steps="1" name="cantidad" label="Cantidad" placeholder="Cantidad de entradas" rows="lg:2 df:1" size="sm" />
