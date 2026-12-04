<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::admin')]
#[Title('Proyectos')]
class Index extends Component
{
    public function mount(): void
    {
        $this->authorize('viewAny', Project::class);
    }

    public function render(): View
    {
        return view('livewire.admin.projects.index', [
            'projects' => Project::query()->with(['client', 'payments'])->latest('started_at')->latest('id')->get(),
        ]);
    }
}
