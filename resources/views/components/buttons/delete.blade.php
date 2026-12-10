@props(['url', 'message', 'redirect' => null, 'size' => 'xs'])

<x-buttons.button type="button" variant="link" color="danger" slim :size="$size"
    :data-delete-url="$url" :data-delete-message="$message" :data-delete-redirect="$redirect" {{ $attributes }}>
    {{ $slot->isEmpty() ? 'Eliminar' : $slot }}
</x-buttons.button>
