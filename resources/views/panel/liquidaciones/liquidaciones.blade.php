@extends('asset.template.panel')

@php
   $panel_name = 'Liquidaciones';
   $icono = 'heroicon-s-briefcase';
@endphp

@section('heder')
   <x-section-header :title="$panel_name" :icono="$icono ?? null">

   </x-section-header>
@endsection

@section('contenido')
   <section class="h-full overflow-y-auto">
      @include('panel.liquidaciones.tablas.liquidaciones')
   </section>
@endsection

@section('scripts')
   <script type="module">
      $('button[data-servicio]').on('click', function() {
         let res = $(this).data('servicio')
         console.log(res);
      })
   </script>
@endsection
