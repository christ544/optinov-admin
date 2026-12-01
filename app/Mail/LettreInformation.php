<?php

namespace App\Mail;

use App\Models\Lettre;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class LettreInformation extends Mailable
{
    public function __construct(public Lettre $lettre) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->lettre->objet_Lettre);
    }

    public function content(): Content
    {
        return new Content(htmlString: nl2br(e($this->lettre->cont_Lettre)));
    }
}
