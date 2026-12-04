<?php

namespace App\Livewire\Admin;

use App\AdminPermission;
use App\Livewire\Concerns\RequiereMiembroDelEquipo;
use App\Models\MessageTemplate;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Editor de plantillas de mensajes. El texto se guarda solo, unos instantes después de dejar de escribir.
 */
#[Layout('layouts::admin')]
#[Title('Plantillas')]
class Templates extends Component
{
    use RequiereMiembroDelEquipo;

    #[Url(as: 'plantilla', except: '')]
    public string $key = '';

    public string $body = '';

    public function mount(): void
    {
        $this->ensureCanEdit();

        $template = MessageTemplate::query()->where('key', $this->key)->first() ?? MessageTemplate::query()->orderBy('id')->firstOrFail();
        $this->select($template->key);
    }

    public function select(string $key): void
    {
        $template = MessageTemplate::query()->where('key', $key)->firstOrFail();

        $this->key = $template->key;
        $this->body = $template->body;
        $this->resetValidation();
    }

    public function updatedBody(): void
    {
        $this->ensureCanEdit();

        $this->validate(['body' => ['required', 'string', 'max:6000']], [], ['body' => 'texto']);

        MessageTemplate::query()->where('key', $this->key)->firstOrFail()->update(['body' => $this->body]);
    }

    public function render(): View
    {
        $templates = MessageTemplate::query()->orderBy('id')->get();

        return view('livewire.admin.templates', [
            'templates' => $templates,
            'current' => $templates->firstWhere('key', $this->key),
        ]);
    }

    private function ensureCanEdit(): void
    {
        $this->ensurePermission(AdminPermission::PlantillasEditar);
    }
}
