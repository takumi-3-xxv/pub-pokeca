<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

//use App\Mail\class OneTimePasswordMail extends Mailable;
//use Illuminate\Support\Facades\Mail;
//Mail::to("***@gmail.com")->send(new OrderShipped());

class OneTimePasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otpwd_str;

    /**
     * Create a new message instance.
     */
    public function __construct($otpwd_str)
    {
        //
        $this->otpwd_str = $otpwd_str;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __("one-time password authorization."),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.onetimepassword-text',
            view: 'emails.onetimepassword',
            with: [
                'app_name' => config("app.name"),
                'app_url' => config("app.url"),
                'otpwd' => $this->otpwd_str,
                'count' => config(
                    'auth.passwords.' .
                    config('auth.defaults.passwords') .
                    '.otpwd.expire'
                ),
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
