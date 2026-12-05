<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InquiryReceived extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(subject: __('contact.notification_subject'));
    }

    public function content(): Content
    {
        return new Content(text: 'backend.inquiries.notification');
    }
}
