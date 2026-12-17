<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPaid extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Thank you! Order '.$this->order->order_no.' is confirmed')
            ->greeting('Hi '.$this->order->name.',')
            ->line('We’ve received your payment of **'.Money::format($this->order->grand_total).'**. Your preloved finds are being prepared.');

        foreach ($this->order->items()->get() as $item) {
            $mail->line('• '.$item->title.($item->size ? ' (Size '.$item->size.')' : '').' — '.Money::format($item->price));
        }

        return $mail
            ->line('Shipping to: '.$this->order->formattedAddress())
            ->action('View your order', $this->order->statusUrl())
            ->line('We’ll email you the tracking number as soon as it ships.')
            ->salutation('Loved once, loved again — EK Preloved');
    }
}
