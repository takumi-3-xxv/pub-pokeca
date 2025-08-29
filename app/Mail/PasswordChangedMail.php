<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

//use App\Mail\class PasswordChangedMail extends Mailable;
//use Illuminate\Support\Facades\Mail;
//Mail::to("***@gmail.com")->send(new OrderShipped());

class PasswordChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nickname = '';

    /**
     * Create a new message instance.
     */
    public function __construct($nickname)
    {
        //
        $this->nickname = $nickname;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'パスワードが変更されました。',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.password-changed-text',
            with: [
                'app_name' => config("app.name"),
                'app_url' => config("app.url"),
                'nickname' => $this->nickname,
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
