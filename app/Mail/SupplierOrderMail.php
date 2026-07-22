<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupplierOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectMail;
    public $messageMail;

    public function __construct($subjectMail, $messageMail)
    {
        $this->subjectMail = $subjectMail;
        $this->messageMail = $messageMail;
    }

    public function build()
    {
        return $this->subject($this->subjectMail)
                    ->view('emails.supplier');
    }
}