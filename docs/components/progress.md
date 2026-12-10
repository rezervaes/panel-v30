# Progreso

`<x-progress>` adapta las variantes visuales de
[Preline Progress](https://preline.co/docs/components/progress.html) al tema del
panel. No requiere JavaScript ni simula avances.

```blade
<x-progress :value="65" label="Completado" />
<x-progress :value="30" :show-value="false" />
<x-progress :value="45" label-position="inside" size="md" color="success" />
<x-progress :value="75" label-position="floating" />
<x-progress :value="20" :rounded="false" />
```

| Propiedad | Predeterminado | Valores / significado |
| --- | --- | --- |
| `value` | `0` | Avance actual entre cero y `max` |
| `max` | `100` | Total; un valor no válido o no positivo se sustituye por 100 |
| `label` | `null` | Título visible y nombre accesible |
| `aria-label` | `Progreso` | Nombre accesible cuando no hay título |
| `show-value` | `true` | Mostrar porcentaje |
| `label-position` | `end` | `end`, `top`, `inside`, `floating` para barras horizontales |
| `variant` | `bar` | `bar`, `vertical`, `steps`, `circular`, `gauge`, `half-gauge` |
| `size` | `sm` | `sm`, `md`, `lg` |
| `color` | `primary` | `primary`, `secondary`, `success`, `danger`, `warning`, `dark`, `blue`, `red`, `green`, `purple`, `orange` |
| `rounded` | `true` | Extremos redondeados |
| `steps` | `4` | Número de segmentos en la variante `steps` (entre 1 y 100) |
| `segments` | `[]` | Segmentos con `value`, `color` y `label`, solo en `bar` |
| `rows` | `null` | Columnas de cuadrícula, como los demás componentes |

Los atributos adicionales (`id`, `class`, etc.) se aplican al contenedor.
Los valores se limitan al intervalo válido. El porcentaje se muestra con hasta
un decimal; los atributos ARIA conservan el valor y el máximo originales.
Con una etiqueta interior, el tamaño `sm` aumenta a `h-4` para que quepa el texto.
Para porcentajes muy pequeños, usa `end` o `top` para evitar que quede recortado.

## Variantes

```blade
{{-- Tres de ocho pasos: 37.5% --}}
<x-progress variant="steps" :value="3" :max="8" :steps="8" label="Configuración" />

<x-progress variant="vertical" :value="60" size="lg" color="purple" label="Ocupación" />

<x-progress variant="circular" :value="75" size="md" color="success" label="Completado" />

<x-progress variant="gauge" :value="60" size="lg" label="Capacidad" />

<x-progress variant="half-gauge" :value="40" size="lg" label="Uso" />
```

Las variantes circulares muestran el porcentaje en el centro. La vertical lo
muestra debajo, o encima con `label-position="top"`. En `steps`, `inside`
muestra el porcentaje al final de la barra.

## Varios segmentos

```blade
<x-progress
    label="Reservas"
    label-position="inside"
    size="md"
    :segments="[
        ['value' => 45, 'color' => 'success', 'label' => 'Confirmadas'],
        ['value' => 20, 'color' => 'warning', 'label' => 'Pendientes'],
        ['value' => 10, 'color' => 'danger', 'label' => 'Canceladas'],
    ]"
/>
```

Con `segments`, el avance es la suma de los segmentos y sustituye a `value`.
Cada segmento se limita a la capacidad restante; nunca se supera `max`.
Sus nombres y porcentajes también se incluyen en el texto accesible.

## Actualización desde JavaScript

El componente representa los valores recibidos al renderizar Blade. Para una
barra simple, puedes actualizar su DOM desde los eventos reales de tu proceso:

```blade
<x-progress id="progreso-tarea" :value="0" label="Procesando" />

<script>
    function actualizarProgreso(value, max = 100) {
        const element = document.getElementById('progreso-tarea');
        if (!element) return;

        max = Number.isFinite(Number(max)) && Number(max) > 0 ? Number(max) : 100;
        value = Number.isFinite(Number(value)) ? Math.min(max, Math.max(0, Number(value))) : 0;
        const percentage = value / max * 100;

        element.setAttribute('aria-valuemax', max);
        element.setAttribute('aria-valuenow', value);
        element.setAttribute('aria-valuetext', `${Math.round(percentage * 10) / 10}%`);
        element.querySelector('[data-progress-bar]').style.width = `${percentage}%`;
        element.querySelector('[data-progress-value]').textContent = `${Math.round(percentage * 10) / 10}%`;
    }
</script>
```

Este ejemplo corresponde a la barra simple con porcentaje al final. Los atributos
`data-progress`, `data-progress-bar` y `data-progress-value` son puntos de acceso
al DOM; no inicializan automáticamente animaciones ni peticiones.
