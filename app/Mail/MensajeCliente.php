<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mensaje a un cliente escrito desde el modal de mensajería (plantilla editada).
 */
class MensajeCliente extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * @param  list<array{path: string, name: string}>  $files  Archivos del disco privado a adjuntar.
     */
    public function __construct(
        public string $subjectLine,
        public string $body,
        public array $files = [],
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address((string) config('trepstom.remitente.address'), (string) config('trepstom.remitente.name')),
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.mensaje-cliente');
    }

    /**
     * @return list<Attachment>
     */
    public function attachments(): array
    {
        return array_map(
            fn (array $file): Attachment => Attachment::fromStorageDisk('local', $file['path'])->as($file['name']),
            $this->files,
        );
    }
}
