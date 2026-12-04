<?php

namespace App\Mail;

use App\Models\Service;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

/**
 * Resumen interno diario de renovaciones (lo envía trepstom:renovaciones).
 */
class ResumenRenovaciones extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  Collection<int, Service>  $upcoming
     * @param  Collection<int, Service>  $expired
     */
    public function __construct(public Collection $upcoming, public Collection $expired) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address((string) config('trepstom.remitente.address'), (string) config('trepstom.remitente.name')),
            subject: 'Renovaciones de hoy: '.$this->upcoming->count().' por vencer y '.$this->expired->count().' vencidos',
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.resumen-renovaciones');
    }
}
