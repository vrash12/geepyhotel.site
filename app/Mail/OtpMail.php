<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code, public int $minutes = 10) {}

    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Your Geepy Hotel verification code')
            ->view('mail.otp_html', [
                'code'    => $this->code,
                'minutes' => $this->minutes,
            ])
            // Provide a plain-text alternative so no HTML→text conversion is needed
            ->text('mail.otp_text', [
                'code'    => $this->code,
                'minutes' => $this->minutes,
            ]);
    }
}
