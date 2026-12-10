@extends('asset.template.full-panel')

@php
   $panel_name = 'Calendario';
   $icono = 'heroicon-o-calendar';
@endphp

@section('heder')
   <x-section-header :small="false" :title="$panel_name" :icono="$icono ?? null">
      {{-- Botón --}}
      <x-buttons.button command="show-modal" commandfor="modal_crear_reserva" size="xs">
         Crear reserva
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="grid lg:grid-cols-[250px_1fr] lg:grid-rows-1 grid-rows-[auto_1fr] items-start overflow-hidden grid-cols-1 gap-3 h-ful h-full">
      {{-- Aside --}}
      <div class="lg:block hidden caja border rounded-xl p-3 space-y-4 divide-y">
         <div class="lg:block hidden pb-4">
            <x-calendario.mes :solo-futuro="false" />
         </div>

         <div class="lg:hidden block pb-4">
            <x-calendario.semana :solo-futuro="false" />
         </div>

         <x-forms.select name="negocio_select" size="sm" label="Negocio" :value="$negocios->first()?->uuid">
            @forelse ($negocios as $negocio)
               <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
            @empty
               <option disabled value="">No hay ninguno</option>
            @endforelse
         </x-forms.select>
      </div>

      {{-- Aside mobile --}}
      <div class="lg:hidden block caja space-y-3">
         <div class="lg:hidden block">
            <x-calendario.semana :solo-futuro="false" />
         </div>

         <div class="caja">
            <x-forms.select name="negocio_select" size="sm" label="Negocio" :value="$negocios->first()?->uuid">
               @forelse ($negocios as $negocio)
                  <option value="{{ $negocio->uuid }}">{{ $negocio->nombre }}</option>
               @empty
                  <option disabled value="">No hay ninguno</option>
               @endforelse
            </x-forms.select>
         </div>

         <div class="lg:hidden block flex items-center justify-between gap-4">
            <x-forms.input class="lg:sm" size="xs" placeholder="Negocio" />

            <x-buttons.button command="show-modal" commandfor="modal_crear_reserva" size="xs" class="ml-auto" variant="solid">
               Añadir reserva
            </x-buttons.button>
         </div>
      </div>

      {{-- Calendario --}}
      <div class="caja grid lg:grid-rows-[auto_1fr] grid-rows-1 gap-3 h-full overflow-y-auto">
         <section id="sec_table">

         </section>
      </div>
   </section>
@endsection

@section('modales')
   <x-drawers.drawer
      id="modal_crear_reserva"
      title="Crear reserva"
      description="Crea una reserva para tu negocio."
      anchura="md">
      <form id="crear_reserva" action="{{ route('api.reserva.servicio.store') }}" method="POST" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
         @csrf
         <x-forms.select size="sm" rows="lg:2 df:1" name="servicio_id" label="Servicio a solicitar">
            @foreach (Auth::user()->negocios->pluck('servicios')->flatten() as $servicio)
               <option
                  value="{{ $servicio->uuid }}"
                  data-hs-select-option="{{ json_encode(['description' => $servicio->negocio->nombre], JSON_UNESCAPED_UNICODE) }}">
                  {{ $servicio->nombre }} - {{ number_format($servicio->precio_base, 2, ',', '.') }} €
               </option>
            @endforeach
         </x-forms.select>

         <hr class="col-span-full my-2">

         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[nombre]" label="Nombre" placeholder="Daniel" />
         <x-forms.input size="sm" rows="lg:1 df:1" name="cliente[apellido]" label="Apellido" placeholder="Gonzalez" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[email]" label="Correo electrónico" placeholder="cliente@ejemplo.com" />

         <hr class="col-span-full my-2">

         <x-forms.input type="date" size="sm" rows="lg:2 df:1" name="fecha[calendario]" label="Fecha" value="{{ Carbon\Carbon::now()->translatedFormat('Y-m-d') }}" />
         <x-forms.input type="time" size="sm" rows="lg:1 df:1" name="fecha[inicio]" label="Hora de inicio" value="{{ Carbon\Carbon::now()->translatedFormat('H:i') }}" />
         <x-forms.input type="time" size="sm" rows="lg:1 df:1" name="fecha[final]" label="Hora finalización" value="{{ Carbon\Carbon::now()->addMinute(10)->translatedFormat('H:i') }}" />
         <x-forms.switch size="sm" rows="lg:2 df:1" name="conf[finalizacion]" label="Finalización manual" description="La reserva finalizará a la hora propuesta." :enable-fields="['fecha[final]']" />

         <hr class="col-span-full my-2">

         <x-forms.switch size="sm" rows="lg:2 df:1" name="conf[whatsapp]" label="Enviar por WhatsApp" description="Envía una notificación por WhatsApp al cliente." :enable-fields="['cliente[telefono]']" />
         <x-forms.input size="sm" rows="lg:2 df:1" name="cliente[telefono]" label="Teléfono" descripcion="Solo 9 dígitos si se envía por WhatsApp" placeholder="644123456" />
      </form>

      @slot('footer')
         <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_crear_reserva">
            Cancelar
         </x-buttons.button>
         <x-buttons.button type="submit" size="sm" form="crear_reserva">
            Crear reserva
         </x-buttons.button>
      @endslot
   </x-drawers.drawer>
@endsection

@section('scripts')
   <script type="module">
      let negocioSeleccionado = $('select[name=negocio_select]').first().val();
      let fechaSeleccionada = document.querySelector('[data-calendario-mes]')?.dataset.activo ||
         $('[data-week-calendar-input]').first().val() ||
         "{{ Carbon\Carbon::now()->translatedFormat('Y-m-d') }}";

      $('select[name=negocio_select]').on('change', function() {
         negocioSeleccionado = $(this).val();
         cargarReservas(negocioSeleccionado);
      })

      document.addEventListener('calendario:seleccion', (event) => {
         fechaSeleccionada = event.detail.fecha;
         cargarReservas(negocioSeleccionado);
      });

      document.addEventListener('week-calendar:change', (event) => {
         fechaSeleccionada = event.detail.date;
         document.querySelector('[data-calendario-mes]')?._mesUpdate?.(fechaSeleccionada);
         cargarReservas(negocioSeleccionado);
      });

      function cargarReservas(negocio) {
         if (!negocio) return;

         ApiRequest.get("/api/loader/r/servicios/" + negocio, {
            data: {
               negocio,
               fecha: fechaSeleccionada,
            },
            errorBanner: true,

            before() {
               $("#sec_table").attr("aria-busy", "true");
            },

            success(data) {
               $("#sec_table").html(data);
               window.RezervaUI.initDropdowns();
            },

            complete() {
               $("#sec_table").removeAttr("aria-busy");
            },
         });
      }

      cargarReservas(negocioSeleccionado);
   </script>

   <script type="module">
      FormRequest.create('#crear_reserva', {
         loadingText: 'Guardando...',
         success(response) {
            console.log(response);
            window.location.reload();
         },
      });
   </script>
@endsection
