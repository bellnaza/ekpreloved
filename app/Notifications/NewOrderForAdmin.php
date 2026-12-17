<?php

namespace App\Notifications;

use App\Models\Order;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderForAdmin extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New order '.$this->order->order_no.' — '.Money::format($this->order->grand_total))
            ->line($this->order->name.' paid '.Money::format($this->order->grand_total).' for '.$this->order->items()->count().' item(s).')
            ->action('Open in admin', url('/admin'));
    }
}
