<?php

namespace App\Services;

use App\Models\Proposal;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Genera el PDF de una propuesta (descarga, adjunto del correo y portal).
 */
class ProposalPdf
{
    public function render(Proposal $proposal): string
    {
        return Pdf::loadView('proposals.pdf', [
            'document' => ProposalDocument::fromProposal($proposal),
            'logo' => $this->logo(),
        ])->setPaper('a4')->output();
    }

    public function filename(Proposal $proposal): string
    {
        return 'Propuesta '.$proposal->number.' - Trepstom.pdf';
    }

    private function logo(): ?string
    {
        $path = public_path('assets/trepstom-horizontal.svg');

        return is_file($path) ? 'data:image/svg+xml;base64,'.base64_encode((string) file_get_contents($path)) : null;
    }
}
