<?php

namespace App\Notifications;

use App\Enums\PayoutStatus;
use App\Models\Payout;
use App\Support\Money;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PayoutProcessed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Payout $payout) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $amount = Money::format($this->payout->amount);

        return $this->payout->status === PayoutStatus::Paid
            ? (new MailMessage)->subject('We’ve sent you '.$amount)
                ->greeting('Hi '.$notifiable->name.',')
                ->line('Your payout of **'.$amount.'** has been transferred to your bank account.')
                ->line('Bank reference: '.$this->payout->reference_no)
                ->action('View your earnings', route('seller.earnings'))
            : (new MailMessage)->subject('About your payout request')
                ->greeting('Hi '.$notifiable->name.',')
                ->line('We couldn’t process your payout of '.$amount.': '.$this->payout->note)
                ->line('The amount is back in your available balance.')
                ->action('View your earnings', route('seller.earnings'));
    }
}
