<?php

namespace App\Mail;

use App\Models\Reminder;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ReminderMail extends Mailable
{
    public function __construct(public Reminder $reminder)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【リマインダー】'.$this->reminder->memo->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.reminder',
        );
    }
}