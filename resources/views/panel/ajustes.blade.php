@extends('asset.template.panel')

@php
   $avatar = Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : '/media/logo/logo.png';
@endphp

@section('contenido')
   <div class="h-full min-h-0 w-full overflow-y-auto px-4 py-4 pt-10">
      <div class="mx-auto max-w-lg space-y-10 ">

         {{-- Sección --}}
         <section class="space-y-6">
            <h6 class="font-medium">
               Ajustes del usuario
            </h6>

            <form enctype="multipart/form-data" id="act_usuario" action="{{ route('auth.act.usuario') }}">
               <div class="grid lg:grid-cols-3 grid-cols-1 gap-4 border rounded-xl p-4">
                  {{-- Campo --}}
                  <x-forms.avatar-input
                     name="avatar"
                     label="Avatar"
                     size="sm"
                     rows="lg:3 df:1"
                     preview="{{ $avatar }}"
                     :max-size="3" />

                  <x-forms.input size="xs" rows="lg:1 df:1" name="nombre" label="Nombre" value="{{ Auth::user()->nombre }}" />
                  <x-forms.input size="xs" rows="lg:1 df:1" name="apellido" label="Apellido" value="{{ Auth::user()->apellido }}" />
                  <x-forms.input size="xs" disabled rows="lg:1 df:1" name="email" label="Correo electrónico" value="{{ Auth::user()->email }}" />

                  <x-buttons.button type="submit" class="mt-5 w-full max-w-[90px]" size="xs" color="blue">
                     Guardar
                  </x-buttons.button>
               </div>
            </form>
         </section>

         {{-- Sección --}}
         <section class="space-y-6">
            <h6 class="font-medium">
               Cambio de contraseña
            </h6>

            <form id="act_pass" action="{{ route('auth.act.usuario') }}">
               <div class="grid lg:grid-cols-2 grid-cols-1 gap-4 border rounded-xl p-4">
                  <x-forms.input size="xs" rows="lg:2 df:1" type="password" name="old-password" label="Contraseña actual" />
                  <x-forms.strong-password size="xs" rows="lg:1 df:1" type="password" name="password" label="Nueva contraseña" placeholder="" />
                  <x-forms.input size="xs" rows="lg:1 df:1" type="password" name="password_confirmation" label="Repite la nueva contraseña" />

                  <x-buttons.button type="submit" class="mt-5 w-full max-w-[90px]" size="xs" color="blue">
                     Guardar
                  </x-buttons.button>
               </div>
            </form>
         </section>

         {{-- Sección --}}
         <section class="flex flex-col items-start gap-5">
            <div class="flex flex-col gap-1">
               <h6 class="font-medium">
                  Autenticación por doble factor
               </h6>
               <span class="text-sm text-gray-500Z">
                  Autenticación por doble factor
               </span>
            </div>

            @if (!Auth::user()->dobleFactor)
               <x-buttons.button class="flex w-auto" command="show-modal" commandfor="modal_doble_factor" size="xs" color="black">
                  Habilitar doble factor
               </x-buttons.button>
            @else
               <x-buttons.button class="flex w-auto" command="show-modal" commandfor="modal_doble_factor" size="xs" color="black">
                  Quitar doble factor
               </x-buttons.button>
            @endif
         </section>

         {{-- Sección --}}
         <section class="flex flex-col items-start gap-5">
            <div class="w-full flex items-center justify-between gap-1">
               <div class="caja">
                  <h6 class="font-medium">
                     Añade un método de pago saliente
                  </h6>
                  <span class="text-sm text-gray-500Z">
                     Selecciona a donde enviaremos tus pagos.
                  </span>
               </div>

               <x-buttons.button class="flex w-auto" command="show-modal" commandfor="modal_add_metodo" size="xs" color="blue">
                  Agregar método
               </x-buttons.button>
            </div>

            <div class="w-full" data-cuentas-cobro>
               <div class="caja w-full">
                  <ul class="flex w-full flex-col">
                     @foreach (Auth::user()->cuentasCobro as $metodo)
                        <li class="w-full inline-flex items-center gap-x-2 py-3 px-4 text-sm font-medium bg-layer border border-layer-line text-layer-foreground -mt-px first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                           <div class="relative flex items-start w-full">
                              <div class="flex items-center h-5">
                                 <input id="cuenta-cobro-{{ $metodo->uuid }}" name="hs-list-group-item-radio" type="radio" value="{{ $metodo->uuid }}" @checked($metodo->predeterminado)
                                    data-update-url="{{ route('api.cuentaCobro.update', ['cuentaCobro' => $metodo->uuid]) }}"
                                    class="shrink-0 size-4 bg-transparent border-line-3 rounded-full shadow-2xs text-primary focus:ring-0 focus:ring-offset-0 checked:bg-primary-checked checked:border-primary-checked disabled:opacity-50 disabled:pointer-events-none">
                              </div>
                              <label for="cuenta-cobro-{{ $metodo->uuid }}" class="block ms-3 w-full text-sm">
                                 <div class="grid gap-1">
                                    <span>{{ $metodo->titular }}</span>
                                    <span class="text-gray-500 text-xs">{{ $metodo->iban }}</span>
                                 </div>
                              </label>
                           </div>
                        </li>
                     @endforeach
                  </ul>
               </div>
            </div>

         </section>

         {{-- Sección --}}
         <section class="space-y-6">
            <form method="post" id="cerrar_sesion" action="{{ route('auth.logout') }}">
               <div class="grid lg:grid-cols-2 grid-cols-1 gap-4">
                  <div class="col-span-full">
                     <x-buttons.button type="submit" class="mt-5" size="sm" color="red">
                        Cerrar sesión
                     </x-buttons.button>
                  </div>
               </div>
            </form>
         </section>
      </div>
   </div>
@endsection

@section('modales')
   <x-modals.modal id="modal_add_metodo" title="Agregar nuevo método de pago" size="md">
      <section class="p-5 space-y-5">
         <form id="crear_metodo_nuevo" action="{{ route('api.cuentaCobro.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
            @csrf

            <x-forms.input size="sm" name="titular" label="Titular de la cuenta" placeholder="Nombre completo" rows="lg:2 df:1" />
            <x-forms.input size="sm" name="iban" label="IBAN" placeholder="ES00 1234 5678 9012 3456" rows="lg:1 df:1" />
            <x-forms.input size="sm" name="bic" label="Código BIC/SWIFT" placeholder="EX001234" rows="lg:1 df:1" />

         </form>
      </section>

      @slot('footer')
         <x-buttons.button type="submit" size="xs" form="crear_metodo_nuevo"> Añadir nuevo método </x-buttons.button>
      @endslot

   </x-modals.modal>

   <x-modals.modal id="modal_add_metodo" title="Doble factor" size="md">
      <section class="p-5 space-y-5">
         @if (!Auth::user()->dobleFactor)
            <form id="crear_qr_auth" action="{{ route('api.doblefactor.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
               @csrf
               <section class="col-span-full">
                  Se te generará un código QR para que puedas asociarlo a tu llavero de doble factor.
               </section>

               <div id="sce2" class="hidden flex w-full col-span-full justify-center">
                  <div class="w-[40%] border border-4 rounded-xl overflow-hidden p-2 relative">
                     <img id="sucimg" alt="">
                  </div>
               </div>

            </form>

            <script type="module">
               FormRequest.create('#crear_qr_auth', {
                  loadingText: 'Guardando...',
                  success(response) {
                     $('#sucimg').attr('src', response.qr)
                     $('#sce2').removeClass('hidden')
                  },
               });
            </script>
         @else
            <form id="eliminar_qr_auth" action="{{ route('api.doblefactor.destroy', ['doblefactor' => Auth::user()->dobleFactor->uuid]) }}" method="DELETE" class="flex flex-col gap-4">
               @csrf
               <section class="col-span-full">
                  Se eliminará el token de doble factor asociado a esta cuenta y tendrás que generar otro token.
               </section>
               <x-buttons.button type="submit" class="flex" size="xs" color="red">
                  Quitar doble factor
               </x-buttons.button>
            </form>

            <script type="module">
               FormRequest.create('#eliminar_qr_auth', {
                  loadingText: 'Guardando...',
                  success(response) {
                     window.location.reload();
                  },
               });
            </script>
         @endif
      </section>

      @if (!Auth::user()->dobleFactor)
         @slot('footer')
            <x-buttons.button type="submit" size="xs" form="crear_qr_auth"> Crear doble factor </x-buttons.button>
         @endslot
      @endif

   </x-modals.modal>
@endsection

@section('scripts')
   <script type="module">
      const cuentas = $('[data-cuentas-cobro] input[type=radio]');
      let seleccionada = cuentas.filter(':checked').val();

      cuentas.on('change', function() {
         const cuenta = this;
         ApiRequest.put(cuenta.dataset.updateUrl, null, {
            errorBanner: true,
            before() {
               cuentas.prop('disabled', true);
            },
            success() {
               seleccionada = cuenta.value;
            },
            error() {
               cuentas.each(function() {
                  this.checked = this.value === seleccionada;
               });
            },
            complete() {
               cuentas.prop('disabled', false);
            },
         });
      });
   </script>

   <script type="module">
      FormRequest.create('#crear_metodo_nuevo', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      FormRequest.create('#act_usuario', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      FormRequest.create('#act_pass', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      FormRequest.create('#double_paso', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>

   <script type="module">
      FormRequest.create('#cerrar_sesion', {
         loadingText: 'Guardando...',
         success(response) {
            window.location.reload();
         },
      });
   </script>
@endsection
