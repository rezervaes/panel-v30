@extends('asset.template.full-panel')

@section('contenido')
   {{-- Sección --}}
   <section class="grid lg:grid-cols-[250px_1fr] lg:grid-rows-1 grid-rows-[auto_1fr] items-start overflow-hidden grid-cols-1 gap-3 p-3 h-full lg:pt-3 pt-19">

      {{-- Aside --}}
      <div class="lg:block hidden caja border rounded-xl p-3 space-y-4 divide-y">
         <div class="lg:block hidden pb-4">
            <x-calendario.mes :solo-futuro="false" />
         </div>

         <div class="lg:hidden block pb-4">
            <x-calendario.semana :solo-futuro="false" />
         </div>

         <div class="caja">
            <x-forms.select size="sm" label="Negocio">
               <option value="primero">Primero</option>
               <option value="segundo">Segundo</option>
            </x-forms.select>
         </div>
      </div>

      {{-- Aside mobile --}}
      <div class="lg:hidden block caja space-y-3">
         <div class="lg:hidden block">
            <x-calendario.semana :solo-futuro="false" />
         </div>

         <div class="caja">
            <x-forms.select size="sm">
               <option value="primero">Primero</option>
               <option value="segundo">Segundo</option>
            </x-forms.select>
         </div>

         <div class="lg:hidden block flex items-center justify-between gap-4">
            <x-forms.input class="lg:sm" size="xs" placeholder="Negocio" />

            <x-buttons.button command="show-modal" commandfor="modal_crear_enlace_pago" size="xs" class="ml-auto" variant="solid">
               Añadir reserva
            </x-buttons.button>
         </div>
      </div>

      {{-- Calendario --}}
      <div class="caja grid lg:grid-rows-[auto_1fr] grid-rows-1 gap-3 h-full overflow-y-auto">
         <!-- Table -->
         <div class="min-w-full">
            <div class="border border-table-line rounded-lg overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb">
               <div class="py-3 px-4 border-b border-table-line">
                  <!-- Header -->
                  <div class="relative max-w-xs">
                     <label for="hs-table-search" class="sr-only">Search</label>
                     <input type="text" name="hs-table-search" id="hs-table-search"
                        class="py-1.5 sm:py-2 px-3 ps-9 block w-full bg-layer border-layer-line shadow-2xs rounded-lg sm:text-sm text-foreground placeholder:text-muted-foreground-1 focus:z-10 focus:border-primary-focus focus:ring-primary-focus disabled:opacity-50 disabled:pointer-events-none"
                        placeholder="Search for items">
                     <div class="absolute inset-y-0 inset-s-0 flex items-center pointer-events-none ps-3">
                        <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <circle cx="11" cy="11" r="8" />
                           <path d="m21 21-4.3-4.3" />
                        </svg>
                     </div>
                  </div>
               </div>
               <!-- End Header -->

               <table class="min-w-full divide-y divide-table-line">
                  <tbody class="divide-y divide-table-line">
                     <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-foreground">John Brown</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">45</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">New York No. 1 Lake Park</td>
                        <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                           <x-buttons.button data-detalle="111222333" size="sm" variant="link">
                              wdoo
                           </x-buttons.button>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <!-- End Table -->
      </div>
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
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" placeholder="Daniel" required />
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" placeholder="Gonzalez" required />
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
