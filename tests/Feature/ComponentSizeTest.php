<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ComponentSizeTest extends TestCase
{
    public function test_switch_renders_target_names_as_json(): void
    {
        $html = Blade::render('<x-forms.switch :enable-fields="[\'cliente[email]\', \'cliente[telefono]\']" checked />');
        preg_match('/data-switch-enable-fields="([^"]+)"/', $html, $matches);
        $this->assertSame(['cliente[email]', 'cliente[telefono]'], json_decode(html_entity_decode($matches[1]), true));
        $this->assertStringNotContainsString('enable-fields=', str_replace('data-switch-enable-fields=', '', $html));
        $this->assertStringNotContainsString('data-switch-enable-fields', Blade::render('<x-forms.switch />'));
    }

    public static function components(): array
    {
        return [
            'button' => ['buttons.button', '', ['sm' => 'px-3 py-2', 'md' => 'px-4 py-3', 'lg' => 'p-4 sm:p-5']],
            'input' => ['forms.input', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'textarea' => ['forms.textarea', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'select' => ['forms.select', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'select tags' => ['forms.select', 'tags multiple', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'checkbox' => ['forms.checkbox', '', ['sm' => 'size-3.5', 'md' => 'size-4', 'lg' => 'size-5']],
            'radio' => ['forms.radio', '', ['sm' => 'size-3.5', 'md' => 'size-4', 'lg' => 'size-5']],
            'switch' => ['forms.switch', '', ['sm' => 'w-9 h-5', 'md' => 'w-11 h-6', 'lg' => 'w-14 h-7']],
            'password' => ['forms.strong-password', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'time' => ['forms.time-picker', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'clipboard' => ['forms.clipboard', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'file' => ['forms.file-input', '', ['sm' => 'file:py-2', 'md' => 'sm:file:py-3', 'lg' => 'file:p-4']],
            'avatar' => ['forms.avatar-input', '', ['sm' => 'size-12', 'md' => 'size-15', 'lg' => 'size-18']],
            'editor' => ['forms.text-editor', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'amount' => ['forms.amount-picker', '', ['sm' => 'text-2xl', 'md' => 'text-4xl', 'lg' => 'text-5xl']],
            'range' => ['forms.range-slider', '', ['sm' => 'h-1 ', 'md' => 'h-2 ', 'lg' => 'h-3 ']],
            'copy' => ['forms.copy-markup', '', ['sm' => 'py-2 px-3', 'md' => 'py-2.5 sm:py-3', 'lg' => 'p-4 sm:text-base']],
            'upload' => ['forms.file-upload-progress', '', ['sm' => 'h-1 ', 'md' => 'h-2 ', 'lg' => 'h-3 ']],
            'group' => ['forms.input-group', '', ['sm' => 'text-xs', 'md' => 'sm:text-sm', 'lg' => 'text-base']],
            'dropdown' => ['dropdowns.dropdown', '', ['sm' => 'min-w-44', 'md' => 'min-w-60', 'lg' => 'min-w-72']],
            'item' => ['dropdowns.item', '', ['sm' => 'py-1.5 px-2', 'md' => 'py-2 px-3', 'lg' => 'py-3 px-4']],
            'month' => ['calendario.mes', '', ['sm' => 'data-day-classes="size-7 ', 'md' => 'data-day-classes="size-8.5 ', 'lg' => 'data-day-classes="size-10 ']],
            'week' => ['calendario.semana', '', ['sm' => 'data-day-classes="h-10 ', 'md' => 'data-day-classes="h-12 ', 'lg' => 'data-day-classes="h-16 ']],
            'navigation' => ['header.nav-items', ':main-items="[[\'label\' => \'Inicio\', \'url\' => \'/\']]" :sections="[]"', ['sm' => 'p-1 text-xs', 'md' => 'p-1.5 lg:text-[14px]', 'lg' => 'p-3 text-base']],
            'panel' => ['panel-frame', '', ['sm' => 'max-w-2xl', 'md' => 'max-w-4xl', 'lg' => 'max-w-6xl']],
            'modal' => ['modals.modal', 'id="test-modal" title="Modal"', ['sm' => 'sm:max-w-sm', 'md' => 'sm:max-w-lg', 'lg' => 'sm:max-w-2xl']],
            'drawer' => ['drawers.drawer', 'id="test-drawer" title="Panel"', ['sm' => 'max-width: 24rem', 'md' => 'max-width: 28rem', 'lg' => 'max-width: 32rem']],
            'progress' => ['progress', '', ['sm' => 'h-1.5', 'md' => 'h-4', 'lg' => 'h-6']],
        ];
    }

    #[DataProvider('components')]
    public function test_sizes_are_rendered_and_invalid_sizes_fall_back(string $component, string $props, array $expected): void
    {
        foreach ($expected as $size => $marker) {
            $html = html_entity_decode(Blade::render("<x-{$component} {$props} size=\"{$size}\">Contenido</x-{$component}>"));
            $this->assertStringContainsString($marker, $html);
            $this->assertDoesNotMatchRegularExpression('/\ssize="(?:sm|md|lg)"/', $html);
        }
        $fallback = $component === 'progress' ? 'sm' : 'md';
        foreach (['', 'size="invalid"'] as $size) {
            $html = html_entity_decode(Blade::render("<x-{$component} {$props} {$size}>Contenido</x-{$component}>"));
            $this->assertStringContainsString($expected[$fallback], $html);
        }
    }

    public function test_field_spacing_matches_normal_input_including_compact_sizes(): void
    {
        foreach (['2xs', 'xs', 'sm', 'md', 'lg', 'invalid'] as $size) {
            $input = $this->fieldClasses('input', $size);
            $expected = $this->spacingClasses($input);
            foreach (['strong-password', 'textarea', 'time-picker', 'clipboard', 'text-editor', 'copy-markup'] as $component) {
                $this->assertSame($expected, $this->spacingClasses($this->fieldClasses($component, $size)), "$component $size");
            }

            foreach (['', 'tags multiple'] as $props) {
                $html = Blade::render("<x-forms.select size=\"{$size}\" searchable {$props} />");
                preg_match('/data-hs-select="([^"]+)"/', $html, $matches);
                $config = json_decode(html_entity_decode($matches[1]), true, flags: JSON_THROW_ON_ERROR);
                $this->assertSame($expected, $this->spacingClasses($config[$props ? 'wrapperClasses' : 'toggleClasses']));
                $this->assertSame($expected, $this->spacingClasses($config['searchClasses']));
                if ($props) {
                    $this->assertStringContainsString('p-0 border-0', $config['tagsInputClasses']);
                }
            }

            $file = $this->fieldClasses('file-input', $size);
            $this->assertSame($expected, $this->spacingClasses(str_replace('file:', '', $file)));
        }
    }

    private function fieldClasses(string $component, string $size): string
    {
        $html = Blade::render("<x-forms.{$component} size=\"{$size}\" />");
        preg_match('/<(?:input|textarea)\b[^>]*class="([^"]+)"/s', $html, $matches);

        return $matches[1];
    }

    private function spacingClasses(string $classes): array
    {
        // End padding is deliberately reserved for select/delete icons.
        $tokens = array_values(array_filter(explode(' ', $classes), static fn ($class) =>
            preg_match('/^(?:sm:)?(?:p[xy]?-[0-9.]+|text-(?:xs|sm|base))$/', $class)
        ));
        sort($tokens);

        return $tokens;
    }

    public function test_group_size_is_inherited_and_child_can_override(): void
    {
        $html = Blade::render('<x-forms.input-group size="lg"><x-forms.input /><x-buttons.button size="sm">Enviar</x-buttons.button></x-forms.input-group>');
        $this->assertStringContainsString('p-4 sm:text-base', $html);
        $this->assertStringContainsString('px-3 py-2 text-sm', $html);
        $html = Blade::render('<x-dropdowns.dropdown size="lg"><x-dropdowns.item>Acción</x-dropdowns.item><x-dropdowns.item size="sm">Otra</x-dropdowns.item></x-dropdowns.dropdown>');
        $this->assertStringContainsString('py-3 px-4 text-base', $html);
        $this->assertStringContainsString('py-1.5 px-2 text-xs', $html);
    }
}
