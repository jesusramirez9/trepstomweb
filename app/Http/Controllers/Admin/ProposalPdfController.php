<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Services\ProposalDocument;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ProposalPdfController extends Controller
{
    /**
     * Descarga el documento de la propuesta en PDF.
     */
    public function download(Proposal $proposal, ProposalDocument $document): Response
    {
        Gate::authorize('downloadPdf', $proposal);

        return $document->pdf($proposal)->download($document->filename($proposal));
    }

    /**
     * Muestra el mismo documento en el navegador, hoja por hoja, para revisar el diseño.
     */
    public function preview(Proposal $proposal, ProposalDocument $document): HttpResponse
    {
        Gate::authorize('view', $proposal);

        return response($document->render($proposal, forScreen: true));
    }
}
