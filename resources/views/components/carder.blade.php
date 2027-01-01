@props([
    'tarjetas' => null,
])

<div class="grid lg:grid-cols-{{ $tarjetas }} grid-cols-1 gap-3">
   {{ $slot }}
</div>
