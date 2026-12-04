<?php

namespace App\Services;

use App\ClientStatus;
use App\Models\Project;
use App\Models\Proposal;
use App\ProjectStatus;
use App\ProposalStatus;
use Illuminate\Support\Facades\DB;

/**
 * Cambios de estado de una propuesta y sus efectos.
 * Al aceptarla (desde el panel o el portal) se crea su proyecto y el cliente pasa a "activo".
 */
class ProposalWorkflow
{
    public function __construct(private ActivityRecorder $activity) {}

    /**
     * @param  string|null  $source  Texto que se agrega al historial, p. ej. "desde el portal".
     */
    public function changeStatus(Proposal $proposal, ProposalStatus $status, ?string $source = null): void
    {
        if ($proposal->status === $status) {
            return;
        }

        DB::transaction(function () use ($proposal, $status, $source): void {
            $proposal->status = $status;

            if ($status === ProposalStatus::Enviada && $proposal->sent_at === null) {
                $proposal->sent_at = now();
            }

            if ($status === ProposalStatus::Aceptada) {
                $proposal->accepted_at ??= now();
                $proposal->sent_at ??= now();
            }

            $proposal->save();

            $this->activity->client($proposal->client_id, 'propuesta', 'Propuesta '.$proposal->number.' marcada como '.mb_strtolower($status->label()).($source !== null ? ' '.$source : ''));

            if ($status === ProposalStatus::Aceptada) {
                $this->createProject($proposal);
            }
        });
    }

    /**
     * Crea el proyecto con el total de la propuesta (una sola vez) y activa al cliente.
     */
    public function createProject(Proposal $proposal): Project
    {
        $proposal->loadMissing(['items', 'client', 'project']);

        if ($proposal->project !== null) {
            return $proposal->project;
        }

        $project = Project::query()->create([
            'client_id' => $proposal->client_id,
            'proposal_id' => $proposal->id,
            'name' => $proposal->plan_name,
            'total' => $proposal->total(),
            'status' => ProjectStatus::EnCurso,
            'started_at' => today(),
        ]);

        $proposal->client->update(['status' => ClientStatus::Activo]);

        $this->activity->client($proposal->client_id, 'proyecto', 'Proyecto '.$project->name.' iniciado');

        return $project;
    }
}
