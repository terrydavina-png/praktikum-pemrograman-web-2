<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginBaruMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $ip,
        public string $waktu,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Login Baru di '.config('app.name'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.login_baru');
    }
}