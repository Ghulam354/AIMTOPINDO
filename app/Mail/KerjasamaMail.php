<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KerjasamaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this
            // FROM = EMAIL WEBSITE (AMAN)
            ->from(
                config('mail.from.address'),
                config('mail.from.name')
            )

            // REPLY KE = EMAIL PENGISI FORM (INI KUNCINYA 🔑)
            ->replyTo(
                $this->data['email'],
                $this->data['full_name']
            )

            ->subject('AIMTOPINDO NUANSA KIMIA')
            ->view('email.UI_email');
    }
}
