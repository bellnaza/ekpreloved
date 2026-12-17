<?php

namespace App\Notifications;

use App\Models\SellerOrder;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SellerItemSold extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SellerOrder $sellerOrder) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $items = $this->sellerOrder->items()->pluck('title')->implode(', ');

        return (new MailMessage)
            ->subject('You made a sale! Please post within 3 days')
            ->greeting('Great news, '.$notifiable->name.'!')
            ->line('Sold: **'.$items.'**')
            ->line('You will earn **'.Money::format($this->sellerOrder->seller_earning).'** once the buyer receives it (includes the shipping fee for your courier).')
            ->line('Please pack it nicely and post it within 3 working days, then add the tracking number.')
            ->action('Ship this order', route('seller.sales'))
            ->salutation('Thank you for selling with EK Preloved');
    }
}
