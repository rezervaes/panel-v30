@props([
    'size' => null,
    'id' => null,
    'fileName' => 'Archivo',
    'fileSize' => null,
    'progress' => 0,
    'status' => 'pending',
    'helper' => null,
    'error' => null,
    'rows' => null,
])

@aware(['size' => 'md'])

@php
    $sizes = ['sm' => ['icon' => 'size-6', 'text' => 'text-xs', 'bar' => 'h-1'], 'md' => ['icon' => 'size-8', 'text' => 'text-sm', 'bar' => 'h-2'], 'lg' => ['icon' => 'size-10', 'text' => 'text-base', 'bar' => 'h-3']];
    $sizing = $sizes[$size] ?? $sizes['md'];
    $componentId = $id ?? 'file-upload-progress-' . \Illuminate\Support\Str::uuid();
    $states = [
        'pending' => 'Pendiente de subir',
        'uploading' => 'Subiendo',
        'complete' => 'Subida completada',
        'error' => 'Error al subir',
    ];
    $currentStatus = $error ? 'error' : (array_key_exists($status, $states) ? $status : 'pending');
    $percentage = is_numeric($progress) ? (int) round(max(0, min(100, (float) $progress))) : 0;
    $percentage = match ($currentStatus) {
        'pending' => 0,
        'complete' => 100,
        default => $percentage,
    };
    $message = $currentStatus === 'error' ? ($error ?: 'No se ha podido subir el archivo.') : $helper;
@endphp

<div
    id="{{ $componentId }}"
    data-file-upload-progress
    data-status="{{ $currentStatus }}"
    {{ $attributes->class(['w-full min-w-0', \App\Support\TailwindRows::classes($rows)]) }}
>
    <div class="mb-2 flex items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-x-3">
            <span class="flex {{ $sizing['icon'] }} shrink-0 items-center justify-center rounded-lg border border-base-300 bg-base-100 text-base-content" aria-hidden="true">
                @isset($icon)
                    {{ $icon }}
                @else
                    <svg class="size-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                        <path d="M14 2v6h6M8 13h8M8 17h5" />
                    </svg>
                @endisset
            </span>
            <div class="min-w-0">
                <p id="{{ $componentId }}-name" data-upload-name class="truncate {{ $sizing['text'] }} font-medium text-base-content" title="{{ $fileName }}">{{ $fileName }}</p>
                @if ($fileSize !== null && $fileSize !== '')
                    <p data-upload-size class="text-xs text-base-content/60">{{ $fileSize }}</p>
                @endif
            </div>
        </div>

        <div class="inline-flex shrink-0 items-center gap-x-2">
            <span id="{{ $componentId }}-status" data-upload-status class="inline-flex items-center" role="status">
                @if ($currentStatus === 'complete')
                    <svg class="size-4 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m8 12 3 3 5-6" />
                    </svg>
                @elseif ($currentStatus === 'error')
                    <svg class="size-4 text-error" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m10.3 3.9-8.1 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0Z" />
                        <path d="M12 9v4M12 17h.01" />
                    </svg>
                @endif
                <span class="sr-only">{{ $states[$currentStatus] }}</span>
            </span>
            @isset($actions)
                {{ $actions }}
            @endisset
        </div>
    </div>

    <div class="flex items-center gap-x-3">
        <div
            class="{{ $sizing['bar'] }} w-full overflow-hidden rounded-full bg-base-300"
            data-upload-progressbar
            role="progressbar"
            aria-labelledby="{{ $componentId }}-name"
            aria-describedby="{{ $componentId }}-status{{ $message ? ' ' . $componentId . '-message' : '' }}"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-valuenow="{{ $percentage }}"
        >
            <div
                data-upload-bar
                @class([
                    'h-full rounded-full transition-[width] duration-500 motion-reduce:transition-none',
                    'bg-primary' => in_array($currentStatus, ['pending', 'uploading']),
                    'bg-success' => $currentStatus === 'complete',
                    'bg-error' => $currentStatus === 'error',
                ])
                style="width: {{ $percentage }}%"
            ></div>
        </div>
        <span data-upload-percentage class="w-10 shrink-0 text-end text-sm tabular-nums text-base-content" aria-hidden="true">{{ $percentage }}%</span>
    </div>

    @if ($message)
        <p
            id="{{ $componentId }}-message"
            data-upload-message
            @if ($currentStatus === 'error') role="alert" @endif
            @class(['mt-2 text-sm', 'text-error' => $currentStatus === 'error', 'text-base-content/60' => $currentStatus !== 'error'])
        >{{ $message }}</p>
    @endif
</div>
