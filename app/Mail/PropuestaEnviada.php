<?php

namespace App\Mail;

use App\Models\Proposal;
use App\Services\Formato;
use App\Services\ProposalDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Propuesta enviada al cliente con el PDF adjunto (se genera al procesar la cola).
 */
class PropuestaEnviada extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Proposal $proposal) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address((string) config('trepstom.remitente.address'), (string) config('trepstom.remitente.name')),
            subject: 'Propuesta '.$this->proposal->number.' · '.$this->proposal->plan_name.' para '.$this->proposal->client->business_name,
        );
    }

    public function content(): Content
    {
        $this->proposal->loadMissing(['client', 'items']);

        return new Content(
            markdown: 'mail.propuesta-enviada',
            with: [
                'firstName' => $this->proposal->client->firstName(),
                'total' => Formato::money($this->proposal->total()),
                'validUntil' => Formato::date(($this->proposal->sent_at ?? now())->addDays($this->proposal->validity_days)),
            ],
        );
    }

    /**
     * @return list<Attachment>
     */
    public function attachments(): array
    {
        $document = app(ProposalDocument::class);

        return [
            Attachment::fromData(fn (): string => $document->pdf($this->proposal)->output(), $document->filename($this->proposal))
                ->withMime('application/pdf'),
        ];
    }
}
