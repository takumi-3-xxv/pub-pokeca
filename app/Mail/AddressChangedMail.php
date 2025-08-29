<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

//use App\Mail\class AddressChangedMail extends Mailable;
//use Illuminate\Support\Facades\Mail;
//Mail::to("***@gmail.com")->send(new OrderShipped());

class AddressChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $email_new;
    public $email_old;
    public $nickname = '';

    /**
     * Create a new message instance.
     */
    public function __construct($nickname, $email_new, $email_old)
    {
        //
        $this->email_new = $email_new;
        $this->email_old = $email_old;
        $this->nickname = $nickname;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'メールアドレスが変更されました。',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.address-changed-text',
            with: [
                'app_name' => config("app.name"),
                'app_url' => config("app.url"),
                'nickname' => $this->nickname,
                'email_new' => $this->email_new,
                'email_old' => $this->email_old,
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
