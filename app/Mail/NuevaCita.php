<?php

namespace App\Mail;

use App\Models\Cita;
use App\Services\AgendaDiagnostico;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NuevaCita extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Cita $cita, public bool $esReprogramacion = false) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->esReprogramacion ? 'Diagnóstico reprogramado' : 'Nuevo diagnóstico agendado',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.nueva-cita',
            with: [
                'fechaLarga' => app(AgendaDiagnostico::class)->fechaLarga($this->cita->fecha->toDateString()),
            ],
        );
    }
}
