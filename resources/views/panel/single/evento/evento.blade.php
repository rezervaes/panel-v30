@extends('asset.template.panel')

@php
   $icono = $evento->icono ? Storage::url($evento->icono) : '/media/logo/logo.png';
   $banner = $evento->banner ? Storage::url($evento->banner) : '/media/logo/banner.png';
@endphp

@section('contenido')
   <x-header.header_content>
      <x-slot:extra_info>
         <div class="flex items-center gap-3">
            {{-- Caja --}}
            <div class="caja relative">
               <img class="size-15 border rounded-xl" src="{{ $icono }}" alt="">
            </div>

            {{-- Caja --}}
            <div class="caja flex flex-col gap-0.5">
               <span class="font-medium flex items-center gap-1">{{ $evento->nombre }}</span>
               <span class="text-gray-500 text-sm">aaaa</span>
            </div>
         </div>
      </x-slot:extra_info>

      <x-buttons.button size="sm" command="show-modal" commandfor="modal_actualizar_evento" variant="solid" color="blue">
         Editar
      </x-buttons.button>
   </x-header.header_content>

   {{-- Portada --}}
   <section class="lg:h-60 h-50 bg-red-500/30 border shadow-sm rounded-lg overflow-hidden">
      <img class="w-full h-full object-cover" src="{{ $banner }}" alt="">
   </section>

   {{-- Sección entradas --}}
   <section class="overflow-x-auto">
      <x-cardhero titulo="Entradas" descripcion="lista de entradas">
         <x-slot:botones>
            <x-buttons.button modal="modal_crear_entrada" size="xs" variant="soft" slim>
               Registrar entrada
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.single.evento.tabla.entradas', ['entradas' => $evento->entradas])
      </x-cardhero>
   </section>

   {{-- Sección entradas --}}
   <section class="overflow-x-auto">
      <x-cardhero titulo="Reservas" descripcion="lista de reservas">
         <x-slot:botones>
            <x-buttons.button modal="modal_crear_reserva" size="xs" variant="soft" slim>
               Crear reserva
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.single.evento.tabla.reservas', ['reservas' => $evento->reservas])
      </x-cardhero>
   </section>

   <template id="tmp_loader_circle">
      <div class="col-span-full" loader>
         <x-loader size="7" />
      </div>
   </template>
@endsection

@section('modales')
   @include('panel.single.evento.modal.actualizar_evento')
   @include('panel.single.evento.modal.crear_entrada')
   @include('panel.single.evento.modal.crear_reserva')
   <section id="modales"></section>
@endsection

@section('scripts')
@endsection
