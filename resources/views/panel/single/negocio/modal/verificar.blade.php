   <x-drawers.drawer abrir anchura="md" id="modal_verificar_negocio" title="Verificar negocio" description="Verifica tu negocio ahora para poder empezar a aceptar pagos online.">
      <form action="{{ route('api.negocio.kyc.store', ['negocio' => $negocio->uuid]) }}" class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="crear_kyc" method="POST">
         @csrf
         <p class="col-span-full text-gray-700">
            Te redirigiremos a Didit para verificar tu identidad.
         </p>

         <x-buttons.button class="col-span-full" type="submit" size="sm">
            Verificar negocio
         </x-buttons.button>
      </form>
   </x-drawers.drawer>

   <script type="module">
      FormRequest.create('#crear_kyc', {
         loadingText: 'Guardando...',
         success(res) {
            window.location.assign(res.data.url);
         },
      });
   </script>
