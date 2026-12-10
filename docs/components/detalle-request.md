# Consultar detalles por AJAX

`DetalleRequest` escucha clics en elementos con `data-detalle` y hace un GET
mediante `ApiRequest`. Está disponible en Blade como `window.DetalleRequest`.
La URL se configura una vez por página o contenedor.

```blade
<button type="button" data-detalle="111222333">Ver detalle</button>

@section('scripts')
    <script type="module">
        DetalleRequest.create('/api/reservas/detalle', {
            success(response, { id, element }) {
                console.log('Detalle recibido:', id, response);
                // Rellena aquí tu modal, drawer o panel.
            },
            error(response, context) {
                console.error('No se pudo cargar el detalle:', context.id, response);
            },
        });
    </script>
@endsection
```

Al pulsar el botón se solicita `GET /api/reservas/detalle?id=111222333`.
La ruta del ejemplo debe sustituirse por un endpoint real de tu aplicación.
El componente no crea rutas ni decide dónde pintar la respuesta.
Usa la sección `scripts` existente de la vista si ya tienes una.

## ID en la ruta

```js
DetalleRequest.create('/api/reservas/{id}', {
    success(response, { id }) {
        console.log(response);
    },
});
```

Solicita `GET /api/reservas/111222333`. El identificador se trata como texto
y se codifica para la URL; conserva los ceros iniciales.

## Opciones

```js
const detalles = DetalleRequest.create('/api/reservas/detalle', {
    scope: '#tabla-reservas', // Por defecto: document. También acepta un elemento.
    param: 'reserva',        // Por defecto: id. Se ignora cuando hay {id}.
    data: { incluir: 'cliente' },
    errorBanner: true,
    loadingText: 'Cargando…',
    before({ id, element }) {
        // Devuelve false para cancelar esta consulta.
    },
    success(response, context) {},
    error(response, context) {},
    complete(context) {},
});

// Deja de escuchar clics; las peticiones ya iniciadas siguen su curso.
detalles.destroy();
```

Las opciones de petición se pasan a `ApiRequest`. Sus callbacks reciben además
`context.id` y `context.element`. Las respuestas JSON se convierten en objetos;
las respuestas HTML se entregan como texto. Los errores muestran el aviso de
`ApiRequest`, salvo que se configure `errorBanner: false`.

La escucha delegada cubre elementos añadidos dinámicamente y clics sobre sus
iconos o hijos. Se ignoran IDs vacíos, controles deshabilitados, clics modificados
y clics repetidos sobre un elemento mientras su consulta está pendiente.
Para elementos interactivos, usa preferentemente `<button type="button">`.

Llamar otra vez a `create` con el mismo contenedor actualiza la configuración sin
duplicar la escucha. Para endpoints diferentes en la misma página, configura
contenedores separados con `scope`. Un clic atendido por un contenedor interior
no dispara también la consulta del exterior.

Desde otro módulo JavaScript:

```js
import DetalleRequest from './components/detalle-request';

DetalleRequest.create('/api/reservas/detalle', {
    success(response) {
        console.log(response);
    },
});
```
