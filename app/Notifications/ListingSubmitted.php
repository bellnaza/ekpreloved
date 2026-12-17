<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListingSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Product $product) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Listing to review: '.$this->product->title)
            ->line(($this->product->seller?->sellerProfile?->shop_name ?? 'A seller').' submitted “'.$this->product->title.'”.')
            ->action('Review listings', url('/admin/products?tab=review'));
    }
}
