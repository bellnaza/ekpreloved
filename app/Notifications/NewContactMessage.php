<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessage extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ContactMessage $message) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New message: '.($this->message->subject ?: 'from '.$this->message->name))
            ->replyTo($this->message->email, $this->message->name)
            ->line('From: '.$this->message->name.' <'.$this->message->email.'>')
            ->line($this->message->message)
            ->line('Just reply to this email to answer them.');
    }
}
