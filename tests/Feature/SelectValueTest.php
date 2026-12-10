<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class SelectValueTest extends TestCase
{
    public function test_database_value_is_passed_to_preline_without_a_native_value_attribute(): void
    {
        $html = Blade::render('<x-forms.select name="modalidad" :value="$saved"><option value="mensual">Mensual</option><option value="anual">Anual</option></x-forms.select>', ['saved' => 'anual']);
        $this->assertSame('anual', $this->config($html)['value']);
        $this->assertDoesNotMatchRegularExpression('/<select\b[^>]*\svalue=/', $html);
    }

    public function test_multiple_and_tags_accept_collections_and_preserve_zero(): void
    {
        foreach (['multiple', 'tags'] as $mode) {
            $html = Blade::render('<x-forms.select '.$mode.' :value="$saved" />', ['saved' => collect([0, 12])]);
            $this->assertSame(['0', '12'], $this->config($html)['value']);
        }
        $this->assertSame('0', $this->config(Blade::render('<x-forms.select :value="0" />'))['value']);
    }

    public function test_old_input_takes_priority_including_nested_field_names(): void
    {
        request()->setLaravelSession(session()->driver());
        session()->flashInput(['cliente' => ['negocio_id' => 'previous']]);
        $html = Blade::render('<x-forms.select name="cliente[negocio_id]" value="saved" />');
        $this->assertSame('previous', $this->config($html)['value']);
    }

    public function test_unset_value_preserves_existing_selection_configuration(): void
    {
        $this->assertArrayNotHasKey('value', $this->config(Blade::render('<x-forms.select><option selected value="a">A</option></x-forms.select>')));
    }

    private function config(string $html): array
    {
        preg_match('/data-hs-select="([^"]+)"/', $html, $matches);

        return json_decode(html_entity_decode($matches[1]), true, flags: JSON_THROW_ON_ERROR);
    }
}
