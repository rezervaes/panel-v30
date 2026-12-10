@extends('asset.template.panel')

@section('heder')
   <x-section-header icono="heroicon-s-megaphone" :title="$evento->nombre">
      <x-buttons.button command="show-modal" commandfor="modal_editar_evento" size="xs">
         Editar evento
      </x-buttons.button>
   </x-section-header>
@endsection

@section('contenido')
   <section class="mx-auto grid max-w-5xl gap-6">
      <div class="caja space-y-4 rounded-xl border p-4">
         <div class="flex flex-wrap items-center gap-3">
            <x-buttons.button :href="route('panel.eventos')" size="xs" slim variant="link">Volver a eventos</x-buttons.button>
            <x-badge :color="$evento->visible ? 'green' : 'red'">{{ $evento->visible ? 'Visible' : 'Oculto' }}</x-badge>
         </div>
         @if ($evento->descripcion)
            <p class="whitespace-pre-line text-sm">{{ $evento->descripcion }}</p>
         @endif
         <dl class="grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div>
               <dt class="text-base-content/60">Negocio</dt>
               <dd>{{ $evento->negocio?->nombre }}</dd>
            </div>
            <div>
               <dt class="text-base-content/60">Fecha y hora</dt>
               <dd>{{ $evento->fecha->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
               <dt class="text-base-content/60">Lugar</dt>
               <dd>{{ $evento->direccion }}, {{ $evento->ciudad }}</dd>
            </div>
            <div>
               <dt class="text-base-content/60">Métodos de pago</dt>
               <dd>{{ implode(', ', array_filter([$evento->pago_online ? 'En línea' : null, $evento->pago_manual ? 'Manual' : null])) ?: 'Sin configurar' }}</dd>
            </div>
         </dl>
      </div>

      @foreach ([
         'entradas' => ['Entradas', 'Añadir entrada', 'crear_entrada'],
         'toppings' => ['Toppings', 'Añadir topping', 'crear_topping'],
         'reservas' => ['Reservas', 'Añadir reserva', 'crear_reserva'],
      ] as $tabla => [$titulo, $accion, $formulario])
         <section class="caja overflow-hidden rounded-xl border">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b p-4">
               <h2 class="text-sm font-semibold">{{ $titulo }}</h2>
               @if ($tabla !== 'entradas' && $evento->entradas->isEmpty())
                  <p class="text-xs text-base-content/60">Añade una entrada primero.</p>
               @else
                  <x-buttons.button command="show-modal" commandfor="modal_{{ $formulario }}" size="xs" slim variant="link">
                     <x-heroicon-s-plus class="size-4" /> {{ $accion }}
                  </x-buttons.button>
               @endif
            </header>
            @include('panel_single.evento.tablas.' . $tabla)
         </section>
      @endforeach
   </section>
@endsection

@section('modales')
   @include('panel_single.evento.modales.editar')
   @include('panel_single.evento.modales.entrada')
   @if ($evento->entradas->isNotEmpty())
      @include('panel_single.evento.modales.topping')
      @include('panel_single.evento.modales.reserva')
   @endif
@endsection

@section('scripts')
   <script type="module">
      document.querySelectorAll('form[data-evento-form]').forEach((form) => {
         const submit = document.querySelector(`button[form="${form.id}"]`);
         const label = submit.textContent;
         $(form).on('form:loading', () => {
            submit.disabled = true;
            submit.textContent = 'Guardando…';
         }).on('form:idle', () => {
            submit.disabled = false;
            submit.textContent = label;
         });
         FormRequest.create(form, {
            success() {
               window.location.reload();
            },
         });
      });
   </script>
@endsection
