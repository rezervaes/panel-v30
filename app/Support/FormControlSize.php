<?php

namespace App\Support;

final class FormControlSize
{
    // The normal input defines the spacing and responsive typography of fields.
    public const CLASSES = [
        '2xs' => 'py-1 px-2 text-xs',
        'xs' => 'py-1.5 px-2.5 text-sm',
        'sm' => 'py-2 px-3 text-sm',
        'md' => 'py-2.5 sm:py-3 px-4 sm:text-sm',
        'lg' => 'p-4 sm:text-base',
    ];

    public static function classes(?string $size): string
    {
        return self::CLASSES[$size] ?? self::CLASSES['md'];
    }

    public static function fileClasses(?string $size): string
    {
        return implode(' ', array_map(static function (string $class): string {
            if (str_contains($class, 'text-')) {
                return $class;
            }

            // Put padding on the native button, preserving responsive variants.
            $parts = explode(':', $class);
            $utility = array_pop($parts);
            $parts[] = 'file';
            $parts[] = $utility;

            return implode(':', $parts);
        }, explode(' ', self::classes($size))));
    }
}
