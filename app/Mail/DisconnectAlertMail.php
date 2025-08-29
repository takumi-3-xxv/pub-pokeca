<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DisconnectAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $alert_str;
    protected $last_updated_at;

    /**
     * Create a new message instance.
     */
    public function __construct($alert_str, $last_updated_at)
    {
        //
        $this->alert_str = $alert_str;
        $this->last_updated_at = $last_updated_at;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【アラート】接続が切れました',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.disconnect-alert-text',
//            view: 'emails.ordershipped',
            with: [
                'app_name' => config("app.name"),
                'app_url' => config("app.url"),
                'alert_str' => $this->alert_str,
                'last_updated_at' => $this->last_updated_at,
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
