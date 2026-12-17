<?php

namespace App\Notifications;

use App\Models\SellerProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSellerApplication extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SellerProfile $profile) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New seller application: '.$this->profile->shop_name)
            ->line($this->profile->user->name.' wants to sell on EK Preloved as “'.$this->profile->shop_name.'”.')
            ->action('Review application', url('/admin/seller-profiles'));
    }
}
