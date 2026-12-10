<?php

namespace App\Support;

final class TailwindRows
{
    /**
     * Convert "lg:2 df:1" into "lg:col-span-2 col-span-1".
     *
     * The public prop remains `rows` to preserve the component API, although
     * its value represents the number of grid columns occupied by the field.
     */
    public static function classes(string|int|null $definition): string
    {
        if ($definition === null || $definition === '') {
            return '';
        }

        $classes = [];
        $tokens = preg_split('/[\s,]+/', trim((string) $definition), -1, PREG_SPLIT_NO_EMPTY);
        $prefixes = ['df' => '', 'sm' => 'sm:', 'md' => 'md:', 'lg' => 'lg:', 'xl' => 'xl:', '2xl' => '2xl:'];

        foreach ($tokens as $token) {
            [$breakpoint, $span] = str_contains($token, ':')
                ? array_pad(explode(':', $token, 2), 2, null)
                : ['df', $token];

            $breakpoint = strtolower((string) $breakpoint);
            $span = strtolower((string) $span);
            $validSpan = $span === 'full' || (ctype_digit($span) && (int) $span >= 1 && (int) $span <= 12);

            if (isset($prefixes[$breakpoint]) && $validSpan) {
                $classes[$breakpoint] = $prefixes[$breakpoint].'col-span-'.$span;
            }
        }

        return implode(' ', $classes);
    }
}
