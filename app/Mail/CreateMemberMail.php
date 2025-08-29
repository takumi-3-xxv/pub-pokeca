<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CreateMemberMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $id;
    protected $pw;

    /**
     * Create a new message instance.
     */
    public function __construct($id, $pw)
    {
        //
        $this->id = $id;
        $this->pw = $pw;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '転売ツール『ポケテン』＋入会特典のご案内',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.create-member-text',
            with: [
                'id' => $this->id,
                'pw' => $this->pw,
                ]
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
