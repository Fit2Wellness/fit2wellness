<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->appointment->email],
            subject: 'New Appointment Request - ' . $this->appointment->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.appointment-submitted',
        );
    }
}
