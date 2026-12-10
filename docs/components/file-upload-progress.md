# Progreso de subida de archivos

`<x-forms.file-upload-progress>` adapta el indicador visual de
[Preline](https://preline.co/docs/components/file-uploading-progress-form.html).
Muestra un archivo por instancia. No selecciona archivos, realiza peticiones ni
simula el progreso: el formulario que sube el archivo debe proporcionar esos datos.

```blade
<x-forms.file-upload-progress
    file-name="documento.pdf"
    file-size="2.4 MB"
    status="uploading"
    :progress="45"
/>
```

| Propiedad | Valor predeterminado | Uso |
| --- | --- | --- |
| `id` | UUID generado | Identificador del componente |
| `file-name` | `Archivo` | Nombre visible, escapado como texto |
| `file-size` | `null` | Tamaño ya formateado, por ejemplo `2.4 MB` |
| `status` | `pending` | `pending`, `uploading`, `complete` o `error` |
| `progress` | `0` | Porcentaje, redondeado y limitado entre 0 y 100 |
| `helper` | `null` | Texto de ayuda |
| `error` | `null` | Mensaje de error; activa el estado `error` |
| `rows` | `null` | Columnas de la cuadrícula, igual que los demás campos |

El estado `pending` muestra 0%; `complete` muestra 100%. Llegar al 100% en
`uploading` no marca el archivo como completado: ese estado debe establecerse
cuando el servidor confirme el resultado.

Para varios archivos, repite el componente:

```blade
<div class="space-y-5">
    @foreach ($files as $file)
        <x-forms.file-upload-progress
            :file-name="$file['name']"
            :file-size="$file['size']"
            :status="$file['status']"
            :progress="$file['progress'] ?? 0"
            :error="$file['error'] ?? null"
        />
    @endforeach
</div>
```

Los slots `icon` y `actions` permiten cambiar el icono y añadir controles con
los eventos del formulario. Las acciones no se incluyen por defecto:

```blade
<x-forms.file-upload-progress file-name="documento.pdf" error="El archivo supera el tamaño permitido.">
    <x-slot:actions>
        <button type="button" class="text-sm text-primary" data-retry-upload>
            Reintentar
        </button>
    </x-slot:actions>
</x-forms.file-upload-progress>
```

En una subida con JavaScript, los atributos `data-upload-progressbar`,
`data-upload-bar` y `data-upload-percentage` permiten actualizar, respectivamente,
`aria-valuenow`, el ancho y el texto del porcentaje dentro de una instancia.
Al cambiar el estado, actualiza también `data-status`, el texto de
`data-upload-status`, los colores y el mensaje. Los atributos de datos son
puntos de acceso al DOM, no activan comportamiento automático.
