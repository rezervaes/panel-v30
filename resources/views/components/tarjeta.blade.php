@props([
    'titulo' => null,
    'valor' => null,
    'haptic' => null,
])

<div class="caja border rounded-lg flex flex-col p-3">
   <span class="font-normal text-xs text-gray-500">{{ $titulo }}</span>
   <span @if ($haptic) {{ $haptic }} @endif class="text-md font-medium mt-1">{{ $valor }}</span>
</div>
