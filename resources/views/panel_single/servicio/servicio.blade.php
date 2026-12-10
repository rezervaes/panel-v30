@extends('asset.template.panel')

@php
    $panel_name = $servicio->nombre;
    $icono = 'heroicon-s-link';
@endphp

@section('heder')
    <x-section-header :title="$panel_name" :icono="$icono ?? null">
        {{-- Botón --}}
        <x-buttons.button command="show-modal" commandfor="modal_editar_servicio" size="xs">
            Editar servicio
        </x-buttons.button>
    </x-section-header>
@endsection

@section('contenido')
    {{-- Sección --}}
    <section class="grid lg:grid-cols-3 grid-cols-1 max-w-4xl mx-auto mt-5 gap-4">
        <div class="border p-3 px-4 rounded-lg shadow-xs flex flex-col gap-1">
            <span class="text-gray-500 text-sm">
                Precio del servicio
            </span>

            <span class="text-md font-medium">
                {{ number_format($servicio->precio_base, 2, ',', '.') }} EUR
            </span>
        </div>

        <div class="border p-3 px-4 rounded-lg shadow-xs flex flex-col gap-1">
            <span class="text-gray-500 text-sm">
                Ganancia estimada (mes)
            </span>

            <span class="text-md font-medium">
                0,00 EUR
            </span>
        </div>

        <div class="border p-3 px-4 rounded-lg shadow-xs flex flex-col gap-1">
            <span class="text-gray-500 text-sm">
                Veces contratado (mes)
            </span>

            <span class="text-md font-medium">
                0,00 EUR
            </span>
        </div>
    </section>

    {{-- Sección --}}
    <section class="grid lg:grid-cols-1 grid-cols-1 max-w-4xl mx-auto gap-5">
        <div class="heder">
            <h5 class="font-medium">
                Historial de reservas
            </h5>
        </div>
        @include('panel_single.servicio.tablas.reservas')
    </section>
@endsection

@section('modales')
    <x-drawers.drawer id="modal_editar_servicio" title="Editar servicio" description="Edita los campos del servicio."
        anchura="md">
        <form id="editar_servicio" action="{{ route('api.servicio.update', ['servicio' => $servicio->uuid]) }}"
            method="PUT" class="grid lg:grid-cols-2 grid-cols-1 gap-4">
            @csrf
            @method('PUT')
            <x-forms.input value="{{ $servicio->nombre }}" size="sm" rows="lg:2 df:1" name="nombre" label="Nombre" />
            <x-forms.input value="{{ $servicio->precio_base }}" type="number" step="0.01" min="0" size="sm"
                rows="lg:2 df:1" name="precio_base" label="Precio" />
            <x-forms.input hidden value="0" name="bloqueo_diario" />
            <x-forms.switch :checked="$servicio->bloqueo_diario" description="Este servicio solo aceptará una reserva por día." size="sm"
                rows="lg:2 df:1" name="bloqueo_diario" label="Bloqueo diario" />
            <x-forms.input hidden value="0" name="visible" />
            <x-forms.switch :checked="$servicio->visible" description="El servicio es visible." size="sm" rows="lg:2 df:1"
                name="visible" label="Visibilidad" />
        </form>

        @slot('footer')
            <x-buttons.button type="button" color="neutral" size="sm" command="close" commandfor="modal_editar_servicio">
                Cancelar
            </x-buttons.button>
            <x-buttons.button type="submit" size="sm" form="editar_servicio">
                Editar servicio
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
        FormRequest.create('#editar_servicio', {
            loadingText: 'Guardando...',
            success(response) {
                window.location.reload();
            },
        });
    </script>
@endsection
