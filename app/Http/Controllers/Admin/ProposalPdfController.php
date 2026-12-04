<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Services\ProposalPdf;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ProposalPdfController extends Controller
{
    /**
     * Descarga el PDF de una propuesta.
     */
    public function __invoke(Proposal $proposal, ProposalPdf $pdf): Response
    {
        Gate::authorize('view', $proposal);

        return response()->streamDownload(
            function () use ($pdf, $proposal): void {
                echo $pdf->render($proposal);
            },
            $pdf->filename($proposal),
            ['Content-Type' => 'application/pdf'],
        );
    }
}
