<?php

namespace App\Mail;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// Tugas 3: email "ada login baru", dikirim lewat queue setiap kali user login.
class LoginBaruMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public CarbonInterface $waktuLogin,   // dicatat saat login, bukan saat email diproses worker
        public ?string $ip,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Login baru ke '.config('app.name'),
        );
    }

    public function content(): Content
    {
        $waktu = $this->waktuLogin
            ->copy()
            ->timezone(config('app.timezone'))
            ->locale('id')
            ->translatedFormat('l, d F Y, H:i:s T');

        return new Content(
            markdown: 'emails.login-baru',
            with: [
                'user'  => $this->user,
                'waktu' => $waktu,
                'ip'    => $this->ip ?? 'tidak diketahui',
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
