<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $email,
        public string $contactSubject, // ✅ renamed to avoid conflict
        public string $body,
    ) {}

    public function build()
    {
        return $this->subject('[Contact] ' . $this->contactSubject)
                    ->markdown('frontend.contact');
    }
}
