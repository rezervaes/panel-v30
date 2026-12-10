<?php

namespace App\Support;

use BackedEnum;
use Illuminate\Contracts\Support\Arrayable;

class SelectValue
{
    public static function normalize(mixed $value, bool $multiple = false): string|array
    {
        if ($value instanceof Arrayable) {
            $value = $value->toArray();
        }

        $values = is_array($value) ? array_values($value) : [$value];
        $values = array_map(static fn ($item) => (string) ($item instanceof BackedEnum ? $item->value : $item), $values);

        return $multiple ? $values : ($values[0] ?? '');
    }
}
