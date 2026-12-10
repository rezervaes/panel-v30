@extends('asset.template.panel')

@section('contenido')
   {{-- Sección --}}
   <section class="flex items-center justify-between">

      <h1 class="font-medium text-lg">
         Nombre del panel
      </h1>

      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_enlace_pago" size="sm">
         Abrir
      </x-buttons.button>
   </section>

   {{-- Sección --}}
   <section class="flex gap-3 grid lg:grid-cols-3 grid-cols-1 p-0">

      <!-- Card -->
      <div class="flex flex-col bg-card border border-card-line shadow-2xs rounded-xl">
         <div class="p-4 space-y-1">
            <p class="text-xs text-muted-foreground-1">
               Ingresos estimados (este mes)
            </p>

            <h3 class="font-medium text-md text-foreground">
               3.298,38 EUR
            </h3>
         </div>
      </div>
      <!-- End Card -->

      <!-- Card -->
      <div class="flex flex-col bg-card border border-card-line shadow-2xs rounded-xl">
         <div class="p-4 space-y-1">
            <p class="text-xs text-muted-foreground-1">
               Ingresos estimados (este mes)
            </p>

            <h3 class="font-medium text-md text-foreground">
               3.298,38 EUR
            </h3>
         </div>
      </div>
      <!-- End Card -->

      <!-- Card -->
      <div class="flex flex-col bg-card border border-card-line shadow-2xs rounded-xl">
         <div class="p-4 space-y-1">
            <p class="text-xs text-muted-foreground-1">
               Ingresos estimados (este mes)
            </p>

            <h3 class="font-medium text-md text-foreground">
               3.298,38 EUR
            </h3>
         </div>
      </div>
      <!-- End Card -->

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
