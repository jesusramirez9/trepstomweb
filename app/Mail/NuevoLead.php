<?php

namespace App\Mail;

use App\LeadOrigen;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NuevoLead extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        $origen = $this->lead->origen === LeadOrigen::Calculadora ? 'calculadora de ahorro' : 'formulario de cotización';

        return new Envelope(
            replyTo: [new Address($this->lead->email, $this->lead->nombre)],
            subject: "Nuevo lead desde la {$origen}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.nuevo-lead',
        );
    }
}
