@extends('asset.template.panel')

@php
   $panel_name = 'Datos del pago';
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_editar_pago" size="xs">
         Editar pago
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="max-w-5xl mx-auto grid lg:grid-cols-1 grid-cols-1 gap-5 overflow-y-auto p-2">

      {{-- Seccion --}}
      <div class="caja space-y-5">
         <div>
            <span class="text-md font-medium">
               Datos del pago
            </span>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel_single.pago.tablas.datos_pago')
         </section>
      </div>

   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_editar_pago"
      title="Editar suscripción"
      description="Editar suscripción."
      anchura="md">
      <form id="editar_pago" action="{{ route('api.pago.update', ['pago' => $pago->uuid]) }}" method="PUT" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         <small class="col-span-full text-gray-500">Los datos de facturación no se pueden cambiar</small>

         <x-forms.input disabled value="{{ $pago->cliente['nombre'] }}" size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" />
         <x-forms.input disabled value="{{ $pago->cliente['apellido'] }}" size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" />
         <x-forms.input disabled value="{{ $pago->cliente['email'] ?? null }}" size="sm" rows="lg:2 df:1" name="cliente[email]" label="Correo electrónico" />
         <x-forms.amount-picker size="sm" rows="lg:2 df:1" value="{{ $pago->monto }}" disabled name="monto" label="Monto" />

         <x-forms.input size="sm" rows="lg:2 df:1" value="{{ $pago->referencia }}" name="referencia" label="Referencia de pago" placeholder="REF01, pago adelantado, coste de envío..." helper="Edita la refencia de pago." />
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_pago">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="editar_pago">
            Editar pago
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-pago]').on('click', function() {
         let res = $(this).data('pago')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#editar_pago', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
