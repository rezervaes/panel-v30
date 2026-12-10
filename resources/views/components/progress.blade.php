@props([
    'value' => 0,
    'max' => 100,
    'label' => null,
    'ariaLabel' => 'Progreso',
    'showValue' => true,
    'labelPosition' => 'end',
    'variant' => 'bar',
    'size' => 'sm',
    'color' => 'primary',
    'rounded' => true,
    'steps' => 4,
    'segments' => [],
    'rows' => null,
])

@php
    $number = static fn ($input, $fallback = 0) => is_numeric($input) && is_finite((float) $input) ? (float) $input : $fallback;
    $maximum = $number($max, 100);
    $maximum = $maximum > 0 ? $maximum : 100;
    $currentValue = max(0, min($maximum, $number($value)));
    $currentVariant = in_array($variant, ['bar', 'vertical', 'steps', 'circular', 'gauge', 'half-gauge'], true) ? $variant : 'bar';
    $position = in_array($labelPosition, ['end', 'top', 'inside', 'floating'], true) ? $labelPosition : 'end';
    $currentSize = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'sm';
    $stepCount = (int) max(1, min(100, $number($steps, 4)));
    $palette = [
        'primary' => ['bg-primary text-primary-foreground', 'text-primary'],
        'secondary' => ['bg-secondary text-secondary-foreground', 'text-muted-foreground-1'],
        'success' => ['bg-teal-500 text-white', 'text-teal-500'],
        'danger' => ['bg-destructive text-destructive-foreground', 'text-destructive'],
        'warning' => ['bg-yellow-400 text-gray-900', 'text-yellow-500'],
        'dark' => ['bg-surface-4 text-foreground-inverse', 'text-foreground'],
        'blue' => ['bg-blue-600 text-white', 'text-blue-600'],
        'red' => ['bg-red-500 text-white', 'text-red-500'],
        'green' => ['bg-green-500 text-white', 'text-green-500'],
        'purple' => ['bg-purple-600 text-white', 'text-purple-600'],
        'orange' => ['bg-orange-500 text-gray-900', 'text-orange-500'],
    ];
    [$barColor, $strokeColor] = $palette[$color] ?? $palette['primary'];
    $parts = [];
    if ($currentVariant === 'bar' && is_iterable($segments)) {
        $remaining = $maximum;
        foreach ($segments as $segment) {
            if (!is_array($segment)) continue;
            $segmentValue = min($remaining, max(0, $number($segment['value'] ?? 0)));
            $remaining -= $segmentValue;
            $parts[] = [
                'percentage' => $segmentValue / $maximum * 100,
                'color' => ($palette[$segment['color'] ?? $color] ?? $palette['primary'])[0],
                'label' => $segment['label'] ?? '',
            ];
        }
        if ($parts) $currentValue = $maximum - $remaining;
    }
    $percentage = $currentValue / $maximum * 100;
    $displayPercentage = round($percentage, 1);
    $valueText = $displayPercentage . '%';
    if ($parts) {
        $valueText .= ': ' . implode(', ', array_map(
            static fn ($part) => ($part['label'] ?: 'Segmento') . ' ' . round($part['percentage'], 1) . '%',
            $parts,
        ));
    }
    $isRound = in_array($currentVariant, ['circular', 'gauge', 'half-gauge'], true);
    $height = ['sm' => 'h-1.5', 'md' => 'h-4', 'lg' => 'h-6'][$currentSize];
    if ($currentVariant === 'bar' && $showValue && $position === 'inside' && $currentSize === 'sm') $height = 'h-4';
    $radiusClass = $rounded ? 'rounded-full' : '';
    $arc = match ($currentVariant) { 'gauge' => 75, 'half-gauge' => 50, default => 100 };
    $rotation = match ($currentVariant) { 'gauge' => 135, 'half-gauge' => 180, default => -90 };
@endphp

<div
    {{ $attributes->class([
        'min-w-0',
        'w-full' => !$isRound && $currentVariant !== 'vertical',
        'inline-flex flex-col items-center' => $isRound || $currentVariant === 'vertical',
        \App\Support\TailwindRows::classes($rows),
    ])->merge([
        'role' => 'progressbar',
        'aria-label' => $label ?: $ariaLabel,
        'aria-valuemin' => 0,
        'aria-valuemax' => $maximum,
        'aria-valuenow' => $currentValue,
        'aria-valuetext' => $valueText,
        'data-progress' => $currentVariant,
    ]) }}
>
    @if ($label || ($showValue && $position === 'top' && !$isRound))
        <div class="mb-2 flex w-full items-center justify-between gap-3 text-sm">
            @if ($label)
                <span class="font-medium text-foreground">{{ $label }}</span>
            @endif
            @if ($showValue && $position === 'top' && !$isRound)
                <span data-progress-value class="ms-auto tabular-nums text-foreground">{{ $displayPercentage }}%</span>
            @endif
        </div>
    @endif

    @if ($isRound)
        <div @class([
            'relative overflow-hidden',
            ['sm' => 'w-20', 'md' => 'w-28', 'lg' => 'w-36'][$currentSize],
            'aspect-[2/1]' => $currentVariant === 'half-gauge',
            'aspect-square' => $currentVariant !== 'half-gauge',
        ])>
            <svg class="block aspect-square w-full" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <g transform="rotate({{ $rotation }} 18 18)" fill="none" stroke-width="2" stroke-linecap="{{ $rounded ? 'round' : 'butt' }}">
                    <circle cx="18" cy="18" r="16" pathLength="100" class="stroke-current text-foreground/10" stroke-dasharray="{{ $arc }} 100" />
                    <circle
                        data-progress-bar
                        cx="18" cy="18" r="16" pathLength="100"
                        class="stroke-current {{ $strokeColor }}"
                        stroke-dasharray="{{ $arc * $percentage / 100 }} 100"
                        @if ($percentage == 0) visibility="hidden" @endif
                    />
                </g>
            </svg>
            @if ($showValue)
                <span data-progress-value @class([
                    'absolute inset-x-0 text-center font-semibold tabular-nums text-foreground',
                    'text-sm' => $currentSize === 'sm',
                    'text-lg' => $currentSize !== 'sm',
                    'bottom-0' => $currentVariant === 'half-gauge',
                    'top-1/2 -translate-y-1/2' => $currentVariant !== 'half-gauge',
                ])>{{ $displayPercentage }}%</span>
            @endif
        </div>
    @elseif ($currentVariant === 'vertical')
        <div @class(['flex h-48 flex-col justify-end overflow-hidden bg-surface-1', $radiusClass, ['sm' => 'w-1.5', 'md' => 'w-4', 'lg' => 'w-6'][$currentSize]])>
            <div data-progress-bar class="w-full shrink-0 {{ $radiusClass }} {{ $barColor }} transition-[height] duration-500 motion-reduce:transition-none" style="height: {{ $percentage }}%"></div>
        </div>
        @if ($showValue && $position !== 'top')
            <span data-progress-value class="mt-2 text-sm tabular-nums text-foreground">{{ $displayPercentage }}%</span>
        @endif
    @else
        @if ($showValue && $position === 'floating')
            <div class="flex justify-end pb-2" style="width: max(2.5rem, {{ $percentage }}%)">
                <span data-progress-value class="rounded-md border border-layer-line bg-layer px-1.5 py-1 text-xs tabular-nums text-layer-foreground shadow-2xs">{{ $displayPercentage }}%</span>
            </div>
        @endif
        <div class="flex items-center gap-x-3">
            @if ($currentVariant === 'steps')
                <div class="flex w-full gap-x-1">
                    @for ($step = 0; $step < $stepCount; $step++)
                        <div class="min-w-0 flex-1 overflow-hidden bg-surface-1 {{ $radiusClass }} {{ $height }}">
                            <div data-progress-bar class="h-full {{ $radiusClass }} {{ $barColor }} transition-[width] duration-500 motion-reduce:transition-none" style="width: {{ max(0, min(100, $percentage * $stepCount - $step * 100)) }}%"></div>
                        </div>
                    @endfor
                </div>
            @else
                <div class="flex w-full overflow-hidden bg-surface-1 {{ $radiusClass }} {{ $height }}">
                    @foreach ($parts ?: [['percentage' => $percentage, 'color' => $barColor, 'label' => '']] as $part)
                        <div
                            data-progress-bar
                            @class([
                                'flex h-full shrink-0 items-center justify-center overflow-hidden whitespace-nowrap text-xs transition-[width] duration-500 motion-reduce:transition-none',
                                $part['color'],
                                $radiusClass => !$parts,
                            ])
                            style="width: {{ $part['percentage'] }}%"
                            @if ($part['label']) title="{{ $part['label'] }}" @endif
                        >
                            @if ($showValue && $position === 'inside')
                                <span data-progress-value>{{ round($part['percentage'], 1) }}%</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
            @if ($showValue && ($position === 'end' || ($position === 'inside' && $currentVariant === 'steps')))
                <span data-progress-value class="shrink-0 text-sm tabular-nums text-foreground">{{ $displayPercentage }}%</span>
            @endif
        </div>
    @endif
</div>
