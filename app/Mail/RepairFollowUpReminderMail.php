<?php

namespace App\Mail;

use App\Models\Diagnosis;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RepairFollowUpReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Diagnosis $diagnosis)
    {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $deviceName = ($this->diagnosis->device->brand ?? '') . ' ' . ($this->diagnosis->device->model ?? 'Smartphone');

        return new Envelope(
            subject: "Konfirmasi Hasil Perbaikan: Bagaimana Kondisi {$deviceName} Anda? (TechSoePair SDG 12)",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.repair-follow-up',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
