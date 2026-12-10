@extends('asset.template.panel')

@php
   $panel_name = 'Pagos';
   $icono = 'heroicon-s-link';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_pago" size="xs">
         Crear enlace
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      @include('panel.pagos.tablas.pagos')
   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_crear_pago"
      title="Crear pago"
      description="Registra un nuevo pago."
      anchura="md">
      <form id="crear_pago" action="{{ route('api.pago.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <x-forms.select size="sm" rows="lg:2 df:1" name="negocio_id" label="Negocio">
            @forelse (Auth::user()->negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @empty
               <option disabled value="">Ninguno</option>
            @endforelse
         </x-forms.select>
         <hr class="col-span-full my-2">

         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" placeholder="Carlos" />
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" placeholder="Herrera" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[email]" helper="Envía el enlace de pago por correo electrónico." placeholder="correo@gmail.com" label="Correo electrónico" />
         <hr class="col-span-full my-2">
         <x-forms.amount-picker size="sm" rows="lg:2 df:1" name="monto" value="10.00" min="10" max="9999.99" step="0.01" label="Monto" />
         <hr class="col-span-full my-2">
         <x-forms.input size="sm" rows="lg:2 df:1" name="referencia" label="Referencia de pago" placeholder="REF01, pago adelantado, coste de envío..." helper="Crea una referencia de pago para enviar." />
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_pago">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_pago">
            Crear enlace
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-servicio]').on('click', function() {
         let res = $(this).data('servicio')
         console.log(res);
      })
   </script>

   <script type="module">
      FormRequest.create('#crear_pago', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            // window.location.reload();
         },
      });
   </script>
@endsection
