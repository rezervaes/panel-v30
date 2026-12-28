   <x-drawers.drawer abrir modal-info anchura="md" id="modal_info_servicio" title="{{ $servicio->nombre }}" description="{{ $servicio->descripcion }}">
      <form method="POST" action="{{ route('api.servicio.update', ['servicio' => $servicio->uuid]) }}" class="mt-1 grid grid-cols-1 gap-4 lg:grid-cols-2" id="actualizar_servicio">
         @csrf
         @method('PUT')

         <x-forms.input :value="$servicio->nombre" label="Nombre" name="nombre" rows="lg:1 df:1" size="sm" />
         <x-forms.input :value="$servicio->precio" type="number" label="Precio" value="10" name="precio" min="1" max="99999" step="0.01" rows="lg:1 df:1" size="sm" />
         <x-forms.textarea :value="$servicio->descripcion" label="Descripción" name="descripcion" rows="lg:2 df:1" size="sm" />
         <x-forms.input :value="$servicio->duracion" type="number" label="Duración (minutos)" value="10" name="duracion" min="1" rows="lg:2 df:1" size="sm" />

         <x-forms.file-input label="Icono" name="icono" rows="lg:2 df:1" size="sm" />
         <x-forms.file-input label="Banner" name="banner" rows="lg:2 df:1" size="sm" />
      </form>

      @slot('footer')
         <x-buttons.button color="neutral" command="close" commandfor="modal_info_servicio" size="sm" type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button form="actualizar_servicio" size="sm" type="submit">
            Actualizar
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>

   <script type="module">
      FormRequest.create('#actualizar_servicio', {
         loadingText: 'Guardando...',
         success(res) {
            window.location.reload();
         },
      });
   </script>
