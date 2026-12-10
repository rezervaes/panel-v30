# Tamaños de componentes

`size="sm|md|lg"` está disponible en los 27 componentes visuales reutilizables. El valor predeterminado y el fallback son `md`, salvo `progress`, que conserva `sm`. Los tamaños adicionales que ya existían se mantienen.

Los controles de formulario, botones e ítems de menú heredan el `size` explícito del componente padre mediante `@aware`; un `size` explícito en el hijo tiene prioridad. `input-group` y `dropdown` permiten dimensionar así sus contenidos. Un tamaño no reconocido usa el fallback de cada componente.

```blade
<x-forms.checkbox size="lg" label="Aceptar" />
<x-forms.strong-password size="sm" />
<x-forms.select size="lg" tags multiple>
    <option value="1">Primero</option>
</x-forms.select>
<x-forms.input-group size="lg">
    <x-forms.input name="nombre" />
    <x-buttons.button size="sm">Guardar</x-buttons.button>
</x-forms.input-group>
<x-calendario.mes size="sm" />
```

## Inventario completo

| Componente | Comportamiento de size |
| --- | --- |
| `alertas` | No aplica actualmente: fragmento de mantenimiento completamente comentado; no renderiza contenido. |
| `buttons.button` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `calendario.mes` | Celdas y controles de navegación; se conserva al regenerar fechas en JavaScript. |
| `calendario.semana` | Celdas y controles de navegación; se conserva al regenerar fechas en JavaScript. |
| `drawers.drawer` | Anchura máxima del panel; drawer conserva la prioridad de anchura. |
| `dropdowns.dropdown` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `dropdowns.item` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `emails.alertas.pagos.completado` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.alertas.pagos.envio` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.alertas.reservas.evento.alerta_general` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.alertas.reservas.evento.reserva` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.alertas.reservas.inscripcion.reserva` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.alertas.reservas.servicio.cancelado` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.alertas.reservas.servicio.confirmado` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.alertas.reservas.servicio.reserva` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.test` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `emails.usuario.bienvenida` | No aplica: documento HTML de correo completo, con medidas inline para clientes de correo. |
| `forms.amount-picker` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.avatar-input` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.checkbox` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.clipboard` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.copy-markup` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.file-input` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.file-upload-progress` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.input-group` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.input` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.radio` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.range-slider` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.select-group` | No independiente: optgroup nativo; el selector padre controla la tipografía y separación de los grupos generados por Preline. |
| `forms.select` | Disparador, opciones, búsqueda, grupos y modo etiquetas. |
| `forms.strong-password` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.switch` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.text-editor` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.textarea` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `forms.time-picker` | Dimensiones, espaciado o tipografía según el control; sm, md y lg. |
| `header.nav-items` | Espaciado, texto e iconos; itemClass e iconClass explícitos tienen prioridad. |
| `modals.modal` | Anchura máxima del panel; drawer conserva la prioridad de anchura. |
| `panel-frame` | Anchura máxima del contenido: sm/2xl, md/4xl, lg/6xl, full/sin límite. El modo full sigue ocupando todo el panel. |
| `progress` | Grosor o diámetro según variante; sm por defecto. |

## Verificación

### Escala común de campos

`App\Support\FormControlSize` centraliza la escala del input normal para input, contraseña, textarea, hora, portapapeles, campos repetibles, editor, select (incluida búsqueda y etiquetas), archivo y botón de avatar.

| Size | Padding vertical | Padding horizontal | Texto |
| --- | --- | --- | --- |
| `2xs` | 1 | 2 | xs |
| `xs` | 1.5 | 2.5 | sm |
| `sm` | 2 | 3 | sm |
| `md` | 2.5; 3 desde sm | 4 | heredado; sm desde sm |
| `lg` | 4 | 4 | heredado; base desde sm |

Los valores son unidades de Tailwind. Se conserva el fallback `md`. Los iconos de selector y eliminación reservan padding al final; el archivo aplica el padding al botón nativo. En select con etiquetas el contenedor aporta el padding y el input interior no añade otro. El avatar conserva sus dimensiones de imagen (y `xl` usa el botón `lg`).

Las variantes floating/underline conservan sus ajustes específicos. Checkbox, radio, switch, range, progreso e importe destacado tienen geometrías propias; sus medidas no equivalen a la caja de un input de texto.

`php artisan test --filter=ComponentSizeTest` comprueba tamaños, defaults, fallback, herencia y overrides en el HTML renderizado. `npm run build` compila las utilidades y los renderizadores JavaScript.

`node --test tests/Frontend/calendar-size.test.mjs` verifica que los calendarios mantienen los tres tamaños al navegar y actualizar fechas.
