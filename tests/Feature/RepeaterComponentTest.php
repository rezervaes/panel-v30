<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class RepeaterComponentTest extends TestCase
{
    public function test_repeater_renders_an_inert_template_with_all_four_field_types(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-forms.repeater name="respuestas" label="Respuestas" :min="1" :max="3">
                <x-forms.input name="label" label="Nombre" />
                <x-forms.textarea name="descripcion" label="Descripción" />
                <x-forms.select name="tipo" label="Tipo"><option value="a">A</option></x-forms.select>
                <x-forms.switch name="visible" label="Visible" />
            </x-forms.repeater>
            BLADE);

        $this->assertStringContainsString('data-repeater-name="respuestas"', $html);
        $this->assertStringContainsString('data-repeater-min="1"', $html);
        $this->assertStringContainsString('data-repeater-max="3"', $html);
        $this->assertStringContainsString('<template data-repeater-template>', $html);
        foreach (['label', 'descripcion', 'tipo', 'visible'] as $name) {
            $this->assertStringContainsString('name="'.$name.'"', $html);
        }
        $this->assertStringContainsString('data-repeater-add', $html);
        $this->assertStringContainsString('data-repeater-remove', $html);
    }
}
