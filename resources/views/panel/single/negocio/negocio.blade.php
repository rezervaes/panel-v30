@extends('asset.template.panel')

@php
   $icono_neg = $negocio->icono ? Storage::url($negocio->icono) : '/media/logo/logo.png';
   $kyc = $negocio->verificacionesKyc()->latest()->first();
@endphp

@section('contenido')
   <x-header.header_content>
      <x-slot:extra_info>
         <div class="flex items-center gap-3">
            {{-- Caja --}}
            <div class="caja relative">
               <img class="size-15 border rounded-xl" src="{{ $icono_neg }}" alt="">
            </div>

            {{-- Caja --}}
            <div class="caja flex flex-col gap-0.5">
               <span class="font-medium flex items-center gap-1">{{ $negocio->nombre }}
                  @if ($negocio->verificado)
                     <x-heroicon-s-check-circle class="size-5 rounded-full text-blue-500" />
                  @endif
               </span>
               <span class="text-gray-500 text-sm">{{ $negocio->direccion }}, {{ $negocio->c_postal }}, {{ ucfirst($negocio->ciudad) }}</span>
            </div>
         </div>
      </x-slot:extra_info>

      <x-buttons.button size="sm" command="show-modal" commandfor="modal_actualizar_negocio" variant="solid" color="blue">
         Editar
      </x-buttons.button>
   </x-header.header_content>

   {{-- Portada --}}
   <section class="lg:h-60 h-50 bg-red-500/30 border shadow-sm rounded-lg overflow-hidden">
      <img class="w-full h-full object-cover" src="{{ $negocio->banner ? Storage::url($negocio->banner) : '/media/logo/banner.png' }}" alt="">
   </section>

   {{-- Sección KYC --}}
   @if ($kyc?->estado != 'aprobado')
      <section class="overflow-x-auto">
         <x-cardhero titulo="Verificación del negocio" descripcion="Verifica tu negocio para poder aceptar pagos online.">

            <x-slot:botones>
               @if (!$kyc)
                  <x-buttons.button modal="modal_verificar_negocio" size="xs" variant="solid" slim>
                     Verificar ahora
                  </x-buttons.button>
               @endif
            </x-slot:botones>

            <div class="p-4">
               @if (!$kyc)
                  <p class="text-gray-500 text-sm">
                     Haz el procedimiento de reconocimiento para poder empezar a operar con cobros online.
                  </p>
               @else
                  @switch($kyc->estado)
                     @case('pendiente')
                        <p class="text-gray-500 text-sm">
                           @if ($urlVerificacion = $kyc->didit_compilance['url'] ?? null)
                              Tienes un procedimiento pendiente de completar,
                              <a href="{{ $urlVerificacion }}" target="_blank" class="text-blue-500" rel="noopener noreferrer">termínalo ahora</a>.
                           @else
                              Tienes un procedimiento pendiente de completar. El enlace de verificación no está disponible.
                           @endif
                        </p>
                     @break

                     @case('aprobado')
                     @break

                     @case('rechazado')
                        <p class="text-gray-500 text-sm">
                           @if ($urlVerificacion = $kyc->didit_compilance['url'] ?? null)
                              <p class="text-red-500 text-sm mb-3">
                                 Tu proceso de KYC ha sido rechazado. Esta decisión no afecta a otros componentes de Rezerva. Puedes volver a intentarlo enviando otra solicitud.
                              </p>

                              <x-buttons.button modal="modal_verificar_negocio" size="xs" variant="solid" slim>
                                 Verificar ahora
                              </x-buttons.button>
                           @else
                              Tienes un procedimiento pendiente de completar. El enlace de verificación no está disponible.
                           @endif
                        </p>
                     @break

                     @default
                  @endswitch
               @endif

            </div>
         </x-cardhero>
      </section>
   @endif

   {{-- Sección servicios --}}
   <section class="overflow-x-auto">
      <x-cardhero titulo="Servicios" descripcion="lista resumida de los servicios registrados.">
         <x-slot:botones>
            <x-buttons.button modal="modal_crear_servicio" size="xs" variant="soft" slim>
               Registrar servicio
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.single.negocio.tabla.servicios')
      </x-cardhero>
   </section>

   {{-- Sección horarios --}}
   <section>
      <x-cardhero titulo="Horarios" descripcion="lista de horarios de {{ $negocio->nombre }}.">
         <x-slot:botones>
            <x-buttons.button modal="modal_crear_horario" size="xs" variant="soft" slim>
               Añadir horario
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.single.negocio.tabla.horarios')
      </x-cardhero>
   </section>
@endsection

@section('modales')
   <section id="modaltab"></section>

   @include('panel.single.negocio.modal.actualizar_negocio')
   @include('panel.single.negocio.modal.servicios')
   @include('panel.single.negocio.modal.horarios')
   @include('panel.single.negocio.modal.verificar')
@endsection

@section('scripts')
   <script type="module">
      FormRequest.create('#crear_horario', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
         error() {
            document.getElementById('error_horario').textContent = 'No se pudo guardar el horario. Inténtalo de nuevo.';
         },
      });

      FormRequest.create('#crear_servicio', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });

      FormRequest.create('#editar_negocio', {
         loadingText: 'Guardando...',
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
