<?php

namespace App\Notifications;

use App\Models\SellerOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderDisputed extends Notification implements ShouldQueue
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
            ->subject('Problem reported on '.$order->order_no)
            ->line($order->name.' reported a problem with the parcel from '.$this->sellerOrder->sellerName().':')
            ->line('“'.$this->sellerOrder->dispute_reason.'”')
            ->line('The seller’s payment is on hold until you resolve it.')
            ->action('Open in admin', url('/admin'));
    }
}
