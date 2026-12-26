<?php

namespace App\Mail;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Announce extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Event $event)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Conférence du ' . $this->event->long_date,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        if ($this->event->canceled) {
            return new Content(
                view: 'mail.notify.cancel',
                with: [
                    'event' => $this->event,
                ]
            );
        }
        else {
            return new Content(
                view: 'mail.notify.announce',
                with: [
                    'event' => $this->event,
                ]
            );
        }
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
