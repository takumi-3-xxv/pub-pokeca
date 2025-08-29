<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

//use App\Mail\class AccountCreatedMail extends Mailable;
//use Illuminate\Support\Facades\Mail;
//Mail::to("***@gmail.com")->send(new OrderShipped());

class AccountDeletedMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $nickname = '';
    protected $email = '';

    /**
     * Create a new message instance.
     */
    public function __construct($nickname, $email)
    {
        //
        $this->nickname = $nickname;
        $this->email = $email;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '登録を解除しました',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.account-deleted-text',
            with: [
                'app_name' => config("app.name"),
                'app_url'  => config("app.url"),
                'nickname' => $this->nickname,
                'email'    => $this->email,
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
