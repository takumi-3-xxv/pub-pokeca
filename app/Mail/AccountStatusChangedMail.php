<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\EditMail;

class AccountStatusChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    private $status;
    private $ea_name;
    private $account_number;
    private $company_name;
    private $platform_name;
    private $user_name;
    private $url_update_deposit;
    private $url_download_ea;
    private $url_download_lib;
    private $url_guide;

    /**
     * Create a new message instance.
     */
    public function __construct($status, $product, $account_number, $company_name, $platform_name, $user_name, $url_update_deposit, $url_download_ea, $url_download_lib)
    {
        //
        $this->status = $status;
        $this->ea_name = $product? $product->name : null;
        $this->account_number = $account_number;
        $this->company_name = $company_name;
        $this->platform_name = $platform_name;
        $this->user_name = $user_name;
        $this->url_update_deposit = $url_update_deposit;
        $this->url_download_ea = $url_download_ea;
        $this->url_download_lib = $url_download_lib;
        $this->url_guide = $product? $product->url_guide : '';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $edit_mail = EditMail::whereNull('deleted_at')->where('status_id', $this->status->id)->first();
        if (!$edit_mail)
            abort(500, 'ステータスが正しくありません');

        return new Envelope(
            subject: $edit_mail->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $edit_mail = EditMail::whereNull('deleted_at')->where('status_id', $this->status->id)->first();
        if (!$edit_mail)
            abort(500, 'ステータスが正しくありません');

        return new Content(
            text: 'emails.'.$edit_mail->name,
            with: [
                'app_name'          => config("app.name"),
                'app_url'           => config("app.url"),
                'user_name'         => $this->user_name,
                'ea_name'           => $this->ea_name,
                'account_number'    => $this->account_number,
                'company_name'      => $this->company_name,
                'platform_name'     => $this->platform_name,
                'url_update_deposit'=> $this->url_update_deposit,
                'url_download_ea'   => $this->url_download_ea,
                'url_download_lib'  => $this->url_download_lib,
                'url_guide'         => $this->url_guide,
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
