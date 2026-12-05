<?php

namespace App\Mail;

use App\Models\CoachProfile;
use App\Models\Season;
use App\Models\SportsSchool;
use App\Services\SchoolMailer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CoachRegistrationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public CoachProfile $coach,
        public SportsSchool $school,
        public Season $season,
    ) {}

    public function envelope(): Envelope
    {
        $from = SchoolMailer::fromAddress($this->school);

        return new Envelope(
            from: new Address($from['address'], $from['name']),
            subject: 'Alta de entrenador confirmada en '.$this->school->name,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.coach-registration-confirmation');
    }
}
