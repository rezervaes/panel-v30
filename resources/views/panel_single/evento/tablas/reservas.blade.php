@php
   $entradasPorUuid = $evento->entradas->keyBy('uuid');
@endphp

<x-table class="bg-base-100">
   <x-slot:header>
      @foreach (['Código', 'Cliente', 'Entrada', 'Cantidad', 'Pago'] as $columna)
         <th class="px-5 py-3 text-start text-xs font-medium uppercase" scope="col">{{ $columna }}</th>
      @endforeach
   </x-slot:header>

   @forelse ($evento->reservas as $reserva)
      @php
         $cliente = trim(implode(' ', array_filter([
            data_get($reserva->cliente, 'nombre'),
            data_get($reserva->cliente, 'apellido'),
         ], 'is_string')));
         $entradaUuid = data_get($reserva->pedido, 'entrada_uuid');
         $cantidad = data_get($reserva->pedido, 'cantidad');
         $estado = data_get($reserva->checkout, 'estado');
      @endphp
      <tr>
         <x-table.td class="py-3 font-medium">{{ $reserva->codigo }}</x-table.td>
         <x-table.td>{{ $cliente ?: '—' }}</x-table.td>
         <x-table.td>{{ is_string($entradaUuid) ? ($entradasPorUuid->get($entradaUuid)?->nombre ?? '—') : '—' }}</x-table.td>
         <x-table.td>{{ is_numeric($cantidad) ? $cantidad : '—' }}</x-table.td>
         <x-table.td class="capitalize">{{ is_string($estado) ? $estado : '—' }}</x-table.td>
      </tr>
   @empty
      <tr><x-table.td colspan="5" class="py-3">Todavía no hay reservas.</x-table.td></tr>
   @endforelse
</x-table>
