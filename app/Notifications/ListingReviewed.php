<?php

namespace App\Notifications;

use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListingReviewed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Product $product) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->greeting('Hi '.$notifiable->name.',');

        return match ($this->product->status) {
            ProductStatus::Active => $mail->subject('Your item is live: '.$this->product->title)
                ->line('Good news! “'.$this->product->title.'” passed review and is now for sale.')
                ->action('See it in the shop', route('product.show', $this->product)),
            ProductStatus::NeedsChanges => $mail->subject('Small changes needed: '.$this->product->title)
                ->line('Your listing “'.$this->product->title.'” needs a small update before it can go live:')
                ->line('“'.$this->product->review_note.'”')
                ->action('Edit your listing', route('seller.listings')),
            default => $mail->subject('About your listing: '.$this->product->title)
                ->line('Sorry, we can’t list “'.$this->product->title.'” on EK Preloved:')
                ->line('“'.$this->product->review_note.'”'),
        };
    }
}
