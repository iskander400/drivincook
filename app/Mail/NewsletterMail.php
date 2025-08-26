<?php

namespace App\Mail;

use App\Models\Newsletter;
use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public $newsletter;
    public $client;
    public $contenuPersonnalise;
    public $tokenDesabonnement;

    /**
     * Create a new message instance.
     */
    public function __construct(Newsletter $newsletter, Client $client, $contenuPersonnalise, $tokenDesabonnement)
    {
        $this->newsletter = $newsletter;
        $this->client = $client;
        $this->contenuPersonnalise = $contenuPersonnalise;
        $this->tokenDesabonnement = $tokenDesabonnement;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject($this->newsletter->sujet)
                    ->from(config('mail.from.address', 'noreply@drivncook.com'), config('mail.from.name', 'DRIV\'N COOK'))
                    ->view('emails.newsletter-html')
                    ->text('emails.newsletter-text')
                    ->with([
                        'contenuPersonnalise' => $this->contenuPersonnalise,
                        'newsletter' => $this->newsletter,
                        'client' => $this->client,
                        'tokenDesabonnement' => $this->tokenDesabonnement
                    ]);
    }
}