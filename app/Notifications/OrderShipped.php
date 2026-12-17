<?php

namespace App\Notifications;

use App\Models\SellerOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderShipped extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public SellerOrder $sellerOrder) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->sellerOrder->order;

        return (new MailMessage)
            ->subject('Your EK Preloved parcel is on its way 📦')
            ->greeting('Hi '.$order->name.',')
            ->line('Part of order '.$order->order_no.' has shipped with **'.$this->sellerOrder->courier.'**.')
            ->line('Tracking number: **'.$this->sellerOrder->tracking_no.'**')
            ->line('When it arrives, please tap “Received” in your account so the seller gets paid. If anything is wrong, report it within 3 days.')
            ->action('View order', $order->statusUrl())
            ->salutation('Loved once, loved again — EK Preloved');
    }
}
