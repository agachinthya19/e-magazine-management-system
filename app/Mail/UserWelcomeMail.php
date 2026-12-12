<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $activityType;

    public function __construct(User $user, string $activityType = 'registration')
    {
        $this->user = $user;
        $this->activityType = $activityType;
    }

    public function envelope(): Envelope
    {
        $subject = $this->activityType === 'registration' 
            ? 'Welcome to Inkwell E-Magazine — Account Created!' 
            : 'Security Alert: New Sign-In to Inkwell E-Magazine';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user_welcome',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}