@props([
    'size' => null,
    'id' => null,
    'name' => 'monto',
    'label' => 'Importe',
    'value' => null,
    'currencyName' => 'moneda',
    'currency' => 'EUR',
    'currencies' => [
        'EUR' => 'Euro',
        'USD' => 'Dólar estadounidense',
        'GBP' => 'Libra esterlina',
    ],
    'presets' => [10, 25, 50, 100],
    'min' => 0.01,
    'max' => null,
    'step' => 0.01,
    'placeholder' => '0.00',
    'error' => null,
    'rows' => null,
    'disabled' => false,
    'required' => false,
    'autofocus' => false,
])

@aware(['size' => 'md'])

@php
    $sizes = ['sm' => ['padding' => 'p-3', 'amount' => 'text-2xl'], 'md' => ['padding' => 'p-4', 'amount' => 'text-4xl'], 'lg' => ['padding' => 'p-6', 'amount' => 'text-5xl']];
    $sizing = $sizes[$size] ?? $sizes['md'];
    $fieldId = $id ?? 'amount-'.strtolower((string) \Illuminate\Support\Str::ulid());
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $currentValue = old($name, $value);
    $currentCurrency = strtoupper((string) old($currencyName, $currency));
@endphp

<div
    data-amount-picker
    @if ($name) data-form-field="{{ $name }}" @endif
    {{ $attributes->class(['relative flex flex-col gap-0.5', \App\Support\TailwindRows::classes($rows)]) }}>
    <div @class([
        'rounded-2xl border bg-base-100',
        $sizing['padding'],
        'border-base-300' => ! $errorMessage,
        'border-error' => $errorMessage,
    ])>
        <label for="{{ $fieldId }}" class="block text-sm text-base-content/60">
            {{ $label }}
        </label>

        <div class="flex items-center gap-x-3 py-2">
            <div class="grow">
                <input
                    id="{{ $fieldId }}"
                    data-amount-input
                    data-form-control
                    type="number"
                    name="{{ $name }}"
                    value="{{ $currentValue }}"
                    min="{{ $min }}"
                    @if (! is_null($max)) max="{{ $max }}" @endif
                    step="{{ $step }}"
                    placeholder="{{ $placeholder }}"
                    @disabled($disabled)
                    @if ($required) required @endif
                    @if ($autofocus) autofocus @endif
                    @if ($errorMessage) aria-invalid="true" aria-describedby="{{ $fieldId }}-error" @endif
                    class="block w-full appearance-none rounded-none border-transparent bg-transparent p-0 {{ $sizing['amount'] }} text-base-content placeholder:text-base-content/50 focus:border-transparent focus:text-base-content focus:ring-0 disabled:pointer-events-none disabled:opacity-50 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
            </div>
        </div>
    </div>

    <p
        data-form-error
        id="{{ $fieldId }}-error"
        aria-hidden="{{ $errorMessage ? 'false' : 'true' }}"
        @class(['mt-2 text-sm text-error', 'hidden' => ! $errorMessage])>
        {{ $errorMessage }}
    </p>
</div>

@once
    <script type="module">
        const initAmountPickers = (scope = document) => {
            scope.querySelectorAll('[data-amount-picker]:not([data-amount-picker-initialized])').forEach((picker) => {
                picker.dataset.amountPickerInitialized = 'true';

                const input = picker.querySelector('[data-amount-input]');
                const currency = picker.querySelector('[data-currency-select]');
                const presets = [...picker.querySelectorAll('[data-amount-preset]')];

                presets.forEach((preset) => {
                    preset.addEventListener('change', () => {
                        if (!preset.checked) return;

                        input.value = Number(preset.value).toFixed(2);
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                });

                input.addEventListener('input', () => {
                    presets.forEach((preset) => {
                        preset.checked = input.value !== '' && Number(preset.value) === Number(input.value);
                    });
                });

                currency?.addEventListener('change', () => {
                    picker.querySelectorAll('[data-currency-label]').forEach((label) => {
                        label.textContent = currency.value;
                    });
                });
            });
        };

        initAmountPickers();
        window.addEventListener('rezerva:amount-picker:init', (event) => {
            initAmountPickers(event.detail?.scope ?? document);
        });
    </script>
@endonce
