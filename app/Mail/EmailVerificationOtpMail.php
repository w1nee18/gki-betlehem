<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailVerificationOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $nama;
    public string $otpCode;
    public int $expiresInMinutes;

    public function __construct(string $nama, string $otpCode, int $expiresInMinutes = 15)
    {
        $this->nama             = $nama;
        $this->otpCode          = $otpCode;
        $this->expiresInMinutes = $expiresInMinutes;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi Email Akun Jemaat - GKI Betlehem DOK II Jayapura',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp-verification',
        );
    }
}

