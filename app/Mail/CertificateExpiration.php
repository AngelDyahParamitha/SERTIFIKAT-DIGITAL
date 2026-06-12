<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CertificateExpiration extends Mailable
{
    use Queueable, SerializesModels;

    public $sertifikat;
    public $jenis_notifikasi;

    /**
     * Create a new message instance.
     */
    public function __construct($sertifikat, $jenis_notifikasi)
    {
        $this->sertifikat = $sertifikat;
        $this->jenis_notifikasi = $jenis_notifikasi;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Peringatan Kadaluarsa Sertifikat - ' . $this->jenis_notifikasi,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.certificate_expiration',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
