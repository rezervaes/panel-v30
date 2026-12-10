@extends('asset.template.panel')

@php
   $panel_name = 'Pedidos';
   $negocios = Auth::user()->negocios;
   $icono = 'heroicon-s-bell';
@endphp

@section('heder')
   <x-section-header :icono="$icono ?? null" :title="$panel_name">

   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      {{-- Pedidos --}}
      <div class="caja overflow-hidden rounded-xl border">
         <div class="flex items-center justify-between border-b p-4">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Pedidos para hoy
               </span>

               <span class="text-xs text-gray-500">
                  Todos los pedidos que salen hoy para tus clientes.
               </span>
            </div>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel.pedidos.tablas.pedidos', ['pedidos' => $pedidos->whereBetween('fecha_recogida', [now()->startOfDay(), now()->endOfDay()])->whereIn('estado', ['pendiente', 'en cocina', 'preparado'])])
         </section>
      </div>
   </section>

   <section class="h-full overflow-y-auto">
      {{-- Pedidos cerrados --}}
      <div class="caja overflow-hidden rounded-xl border">
         <div class="flex items-center justify-between border-b p-4">
            <div class="flex flex-col gap-1">
               <span class="text-sm font-medium">
                  Pedidos cerrados
               </span>

               <span class="text-xs text-gray-500">
                  Lista de pedidos que han sido entregados.
               </span>
            </div>
         </div>

         {{-- Campo --}}
         <section>
            @include('panel.pedidos.tablas.pedidos_cerrados', ['pedidos' => $pedidos->whereIn('estado', ['entregado'])])
         </section>
      </div>
   </section>
@endsection

@section('modales')
   <x-drawers.drawer anchura="xl" id="modal_crear_pedido" title="Registrar pedido">
      <form action="{{ route('api.pedido.store') }}"
         class="space-y-6"
         id="crear_pedido"
         method="POST">
         @csrf
         <p class="text-error hidden text-sm" data-form-general-error role="alert"></p>

         <x-forms.select :value="$negocios->count() === 1 ? $negocios->first()->uuid : null"
            label="Negocio"
            name="negocio_id"
            required
            size="sm">
            @foreach ($negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @endforeach
         </x-forms.select>

         <fieldset>
            <legend class="mb-3 text-sm font-semibold">Datos del cliente</legend>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
               <x-forms.input autocomplete="given-name"
                  label="Nombre"
                  name="cliente[nombre]"
                  required
                  size="sm" />
               <x-forms.input autocomplete="family-name"
                  label="Apellido"
                  name="cliente[apellido]"
                  size="sm" />
               <x-forms.input autocomplete="email"
                  label="Correo electrónico"
                  name="cliente[email]"
                  size="sm"
                  type="email" />
               <x-forms.input autocomplete="tel"
                  label="Teléfono"
                  name="cliente[telefono]"
                  size="sm"
                  type="tel" />
            </div>
         </fieldset>

         <x-forms.repeater :min="1"
            add-text="Añadir artículo"
            label="Artículos del pedido"
            name="pedido[articulos]"
            remove-text="Quitar artículo"
            size="sm">
            <x-forms.input label="Artículo"
               name="nombre"
               required
               size="sm" />
            <x-forms.input label="Cantidad"
               min="1"
               name="cantidad"
               required
               size="sm"
               step="1"
               type="number"
               value="1" />
         </x-forms.repeater>

         <fieldset>
            <legend class="mb-3 text-sm font-semibold">Importe y recogida</legend>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
               <x-forms.input label="Total"
                  max="99999999.99"
                  min="0"
                  name="total"
                  required
                  size="sm"
                  step="0.01"
                  type="number" />
               <x-forms.input label="Fecha y hora de recogida"
                  name="fecha_recogida"
                  size="sm"
                  type="datetime-local" />
            </div>
         </fieldset>
      </form>

      @slot('footer')
         <x-buttons.button color="neutral"
            command="close"
            commandfor="modal_crear_pedido"
            size="sm"
            type="button">
            Cancelar
         </x-buttons.button>
         <x-buttons.button :disabled="$negocios->isEmpty()"
            form="crear_pedido"
            id="guardar_pedido"
            size="sm"
            type="submit">
            Guardar pedido
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      const submit = document.getElementById('guardar_pedido');
      FormRequest.create('#crear_pedido', {
         beforeSubmit() {
            submit.disabled = true;
            submit.textContent = 'Guardando...';
         },
         complete() {
            submit.disabled = false;
            submit.textContent = 'Guardar pedido';
         },
         success() {
            window.location.reload();
         },
      });
   </script>
@endsection
