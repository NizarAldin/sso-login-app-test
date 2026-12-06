<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SelamatDatangMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Tugas 5: format bawaan sekarang 'markdown'.
     * Format 'html' (Blade biasa dari modul) tetap ada supaya bisa dibandingkan.
     */
    public function __construct(public User $user, public string $format = 'markdown')
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Selamat Datang di '.config('app.name'),
        );
    }

    public function content(): Content
    {
        if ($this->format === 'html') {
            return new Content(
                view: 'emails.selamat_datang',
                with: ['user' => $this->user],
            );
        }

        return new Content(
            markdown: 'emails.selamat-datang',
            with: ['user' => $this->user],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
