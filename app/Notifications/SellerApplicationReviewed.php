<?php

namespace App\Notifications;

use App\Enums\SellerStatus;
use App\Models\SellerProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SellerApplicationReviewed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SellerProfile $profile, public ?string $note = null) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->greeting('Hi '.$notifiable->name.',');

        return $this->profile->status === SellerStatus::Approved
            ? $mail->subject('Welcome to EK Preloved sellers!')
                ->line('Your seller account “'.$this->profile->shop_name.'” is approved. You can start listing your items now.')
                ->action('List your first item', route('seller.listings.create'))
            : $mail->subject('About your EK Preloved seller application')
                ->line('Thank you for applying. We can’t approve your seller account at the moment:')
                ->line('“'.$this->note.'”')
                ->line('You’re welcome to reply to this email if you have questions.');
    }
}
