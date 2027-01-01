@extends('asset.template.panel')

@php
   $pagos = $negocios->pluck('pagos')->sortByDesc('id')->flatten(1);
   $pendientes = $pagos->where('estado', 'pendiente')->sortByDesc('id');
   $completados = $pagos->where('estado', 'pagado')->sortByDesc('id');

   $ganancias = $completados
       ->whereBetween('created_at', [now()->subMonthsNoOverflow(5)->startOfMonth(), now()->endOfMonth()])
       ->groupBy(fn($pago) => $pago->created_at->format('Y-m'))
       ->map(fn($pagos) => $pagos->sum('monto'))
       ->sortKeysDesc();
   // SETS
   $inicio = Carbon\Carbon::now();
   $fin = Carbon\Carbon::now();

   // Seteadores
   $res_hoy = $completados->whereBetween('created_at', [$inicio->startOfDay(), $fin->endOfDay()])->sum('monto');
   $res_mes = $completados->whereBetween('created_at', [$inicio->startOfMonth(), $fin->endOfMonth()])->sum('monto');
   $res_pen = $pendientes->whereBetween('created_at', [$inicio->startOfMonth(), $fin->endOfMonth()])->sum('monto');

   $ahora = now();
   $ganancias = $completados
      ->whereBetween('created_at', [$ahora->copy()->startOfMonth()->subMonths(5), $ahora])
      ->groupBy(fn ($pago) => $pago->created_at->format('Y-m'))
      ->map(fn ($grupo) => $grupo->sum('monto'))
      ->sortKeysDesc();
@endphp

@section('contenido')
   <x-header.header_content descripcion="Consulta todos los pagos relacionados con tus negocios" titulo="Pagos"></x-header.header_content>

   <x-carder tarjetas="3">
      <x-tarjeta haptic="data-span-hoy" titulo="Ingresado hoy" valor="{{ number_format($res_hoy, 2, ',', '.') }} EUR"></x-tarjeta>
      <x-tarjeta haptic="data-span-mes" titulo="Ingresado este mes" valor="{{ number_format($res_mes, 2, ',', '.') }} EUR"></x-tarjeta>
      <x-tarjeta haptic="data-span-pendiente" titulo="Pendiente de cobro (este mes)" valor="{{ number_format($res_pen, 2, ',', '.') }} EUR"></x-tarjeta>
   </x-carder>

   <section>
      <x-cardhero titulo="Tabla de pagos" descripcion="Pagos que aún están pendientes de pagar por parte de tus clientes.">
         <x-slot:botones>
            <x-buttons.button size="xs" command="show-modal" commandfor="modal_crear_servicio" variant="soft" color="blue">
               Crear pago
            </x-buttons.button>
         </x-slot:botones>

         @include('panel.modulos.pagos.tabla.pagos_pendientes', ['pagos_pendientes' => $pendientes])
      </x-cardhero>
   </section>

   <section>
      <x-cardhero titulo="Pagos procesados" descripcion="Pagos que se han procesado con éxito">
         @include('panel.modulos.pagos.tabla.pagos_completados', ['pagos_completados' => $completados])
      </x-cardhero>
   </section>

   <section>
      <x-cardhero titulo="Resumen de ganancias" descripcion="Ingresos del mes actual y los cinco anteriores.">
         @include('panel.modulos.pagos.tabla.ganancias')
      </x-cardhero>
   </section>
@endsection

@section('modales')
   @include('panel.modulos.pagos.modal.crear_pago')
   <section id="modales"></section>
@endsection

@section('scripts')
   <script type="module">
      $(document).on('click', 'button[data-pago]', function() {
         ApiRequest.get('/api/v1/pago/' + this.dataset.pago, {
            key: 'detalle-pago',
            trigger: this,
            success(res) {
               $('#modales').html(res.pago);
               RezervaUI.initClipboard();
            },
         });
      });
   </script>
@endsection
