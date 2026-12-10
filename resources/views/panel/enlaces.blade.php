@extends('asset.template.full-panel')

@php
   $panel_name = 'Enlaces de pago';
   $icono = 'heroicon-s-credit-card';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_enlace_pago" size="xs">
         Abrir
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   {{-- Sección --}}
   <section class="flex gap-3 grid lg:grid-cols-3 grid-cols-1">
      <!-- Card -->
      <div class="flex flex-col bg-base-100 border border-base-300 shadow-2xs rounded-md">
         <div class="p-4 space-y-1">
            <p class="text-xs text-base-content/60">
               Ingresos estimados (este mes)
            </p>

            <h3 class="font-medium text-md text-base-content">
               3.298,38 EUR
            </h3>
         </div>
      </div>
      <!-- End Card -->

      <!-- Card -->
      <div class="flex flex-col bg-base-100 border border-base-300 shadow-2xs rounded-md">
         <div class="p-4 space-y-1">
            <p class="text-xs text-base-content/60">
               Ingresos estimados (este mes)
            </p>

            <h3 class="font-medium text-md text-base-content">
               3.298,38 EUR
            </h3>
         </div>
      </div>
      <!-- End Card -->

      <!-- Card -->
      <div class="flex flex-col bg-base-100 border border-base-300 shadow-2xs rounded-md">
         <div class="p-4 space-y-1">
            <p class="text-xs text-base-content/60">
               Ingresos estimados (este mes)
            </p>

            <h3 class="font-medium text-md text-base-content">
               3.298,38 EUR
            </h3>
         </div>
      </div>
      <!-- End Card -->
   </section>

   <section class="border rounded-md">
      <x-table>
         <thead class="bg-base-200">
            <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Name</th>
            <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Name</th>
            <th scope="col" class="px-5 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Name</th>
            <th scope="col" class="px-5 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase"></th>
         </thead>
         @for ($i = 0; $i < 6; $i++)
            <tr>
               <x-table.td class="font-medium">John Brown</x-table.td>
               <x-table.td>45</x-table.td>
               <x-table.td>wdiid</x-table.td>
               <x-table.td class="text-end">
                  <x-buttons.button size="xs" variant="link">
                     Detalles
                  </x-buttons.button>
               </x-table.td>
            </tr>
         @endfor
      </x-table>
   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_crear_enlace_pago"
      title="Crear enlace de pago"
      description="Genera un enlace y envíalo al cliente por email o WhatsApp."
      anchura="md">
      <form id="crear_enlace_pago" action="" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" placeholder="Daniel" />
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" placeholder="Gonzalez" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[email]" label="Correo electrónico" placeholder="cliente@ejemplo.com" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[telefono]" label="Teléfono" descripcion="Solo 9 dígitos si se envía por WhatsApp" placeholder="644123456" />
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_enlace_pago">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_enlace_pago">
            Crear enlace
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection
