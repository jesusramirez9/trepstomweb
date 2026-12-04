<?php

namespace Tests\Feature\Admin;

use App\AdminRole;
use App\Livewire\Admin\Templates;
use App\Models\MessageTemplate;
use App\Models\User;
use App\Services\TemplateRenderer;
use Database\Seeders\MessageTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TemplatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_a_template_saves_it(): void
    {
        $this->seed(MessageTemplateSeeder::class);

        Livewire::actingAs(User::factory()->withRole(AdminRole::Administrador)->create())
            ->test(Templates::class)
            ->call('select', 'cobranza')
            ->set('body', 'Hola {nombre}, tu saldo es {saldo}.')
            ->assertHasNoErrors();

        $this->assertSame('Hola {nombre}, tu saldo es {saldo}.', MessageTemplate::query()->where('key', 'cobranza')->value('body'));
    }

    public function test_variables_are_replaced_and_unknown_ones_are_kept(): void
    {
        $text = app(TemplateRenderer::class)->render('Hola {nombre}, entra en {enlace}.', ['nombre' => 'Rosa']);

        $this->assertSame('Hola Rosa, entra en {enlace}.', $text);
    }

    public function test_roles_without_permission_cannot_edit_templates(): void
    {
        $this->actingAs(User::factory()->withRole(AdminRole::Soporte)->create())
            ->get(route('admin.templates'))
            ->assertForbidden();
    }
}
