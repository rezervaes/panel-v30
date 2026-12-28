@foreach ($reservas as $reserva)
   <tr>
      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-foreground">John Brown</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">45</td>
      <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">New York No. 1 Lake Park</td>
      <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
         <x-buttons.button data-detalle="111222333" size="sm" variant="link">
            wdoo
         </x-buttons.button>
      </td>
   </tr>
@endforeach
