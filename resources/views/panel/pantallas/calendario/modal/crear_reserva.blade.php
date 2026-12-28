<x-drawers.drawer
   id="modal_crear_reserva"
   title="Crear reserva"
   description="Crea una nueva reserva para tu negocio"
   anchura="md">
   <form id="crear_reserva" action="" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
      @csrf
      <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" placeholder="Daniel" required />
      <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" placeholder="Gonzalez" required />
      <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[email]" label="Correo electrónico" placeholder="cliente@ejemplo.com" />
      <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[telefono]" label="Teléfono" descripcion="Solo 9 dígitos si se envía por WhatsApp" placeholder="644123456" />
   </form>

   @slot('footer')
      <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_reserva">
         Cancelar
      </x-buttons.button>
      <x-buttons.button type="submit" size="sm" form="crear_reserva">
         Crear enlace
      </x-buttons.button>
   @endslot
</x-drawers.drawer>
