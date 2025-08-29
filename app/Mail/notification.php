<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Appointments;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Content;

class Notification extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;

    public function __construct(Appointments $appointment)
    {
        $this->appointment = $appointment;
    }

    public function envelope(): Envelope
    {
        $status = ucfirst($this->appointment->status);

        return new Envelope(
            subject: "Your Appointment Has Been {$status}"
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.notification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
