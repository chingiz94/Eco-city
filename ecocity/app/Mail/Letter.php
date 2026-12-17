<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class Letter extends Mailable
{
    public function __construct(public string $heading, public string $messageText) {}

    public function build()
    {
        return $this->subject($this->heading)->view('letter');
    }
}
