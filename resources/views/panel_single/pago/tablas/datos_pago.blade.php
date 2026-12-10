<x-table class="border bg-base-100">
   <tbody class="divide-y">
      <tr>
         <x-table.td class="py-3 font-medium">Cliente</x-table.td>
         <x-table.td class="py-3 font-medium">{{ $pago->cliente['nombre'] }} {{ $pago->cliente['apellido'] }}</x-table.td>
      </tr>

      <tr>
         <x-table.td class="py-3 font-medium">Fecha de emisión</x-table.td>
         <x-table.td class="font-medium">{{ Carbon\Carbon::parse($pago->inicio)->translatedFormat('l d F, H:i\h') }}</x-table.td>
      </tr>

      <tr>
         <x-table.td class="py-3 font-medium">Estado</x-table.td>
         <x-table.td>
            @switch($pago->estado)
               @case('pendiente')
                  <x-badge color="yellow">Pendiente</x-badge>
               @break

               @case('pagado')
                  <x-badge color="green">Pagado</x-badge>
               @break

               @case('fallido')
                  <x-badge color="red">Fallido</x-badge>
               @break

               @default
            @endswitch
         </x-table.td>
      </tr>

      <tr>
         <x-table.td class="py-3 font-medium">Monto solicitado</x-table.td>
         <x-table.td class="font-medium">{{ number_format($pago->monto, 2, ',', '.') }} EUR</x-table.td>
      </tr>

      @if ($pago->estado == 'pagado')
         <tr>
            <x-table.td class="py-3 font-medium">
               <div class="flex flex-col">
                  <span>
                     Neto
                  </span>

                  <span class="font-light text-xs text-gray-500">
                     Cantidad a percibir
                  </span>
               </div>
            </x-table.td>
            <x-table.td class="py-3 font-medium">
               @if (isset($pago->cliente['checkout']['neto']))
                  {{ number_format($pago->cliente['checkout']['neto'], 2, ',', '.') }} {{ strtoupper($pago->cliente['checkout']['moneda'] ?? 'eur') }}
               @else
                  Pendiente de calcular por Stripe
               @endif
            </x-table.td>
         </tr>
      @endif
   </tbody>
</x-table>
