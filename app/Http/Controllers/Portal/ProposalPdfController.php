<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ClientUser;
use App\Models\Proposal;
use App\Services\ProposalDocument;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ProposalPdfController extends Controller
{
    /**
     * El cliente descarga el PDF de una de sus propuestas enviadas o aceptadas.
     */
    public function __invoke(Proposal $proposal, ProposalDocument $document): Response
    {
        $clientUser = auth('client')->user();
        abort_unless($clientUser instanceof ClientUser, 403);

        Gate::forUser($clientUser)->authorize('downloadPdf', $proposal);

        return $document->pdf($proposal)->download($document->filename($proposal));
    }
}
