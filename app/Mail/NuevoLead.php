<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Aviso interno de una consulta nueva desde el formulario o la calculadora de la landing.
 */
class NuevoLead extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: filled($this->inquiry->email) ? [new Address((string) $this->inquiry->email, $this->inquiry->name)] : [],
            subject: 'Nueva consulta desde '.mb_strtolower($this->inquiry->source->label()),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.nuevo-lead',
        );
    }
}
