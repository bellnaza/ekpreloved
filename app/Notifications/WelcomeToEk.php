<?php

namespace App\Notifications;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent once, right after someone creates an account. */
class WelcomeToEk extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $sell = Setting::marketplaceOn()
            ? 'Have things your family no longer uses? You can open your own little shop on EK Preloved too.'
            : 'Have clothes or home items you no longer use? Send them to us. We check every piece and buy the ones in good condition.';

        return (new MailMessage)
            ->subject('Welcome to EK Preloved 💕')
            ->greeting('Hi '.str($notifiable->name)->before(' ').',')
            ->line('Thank you for joining EK Preloved, where good clothes and home finds get a second life.')
            ->line('Every piece is checked by hand, honestly described (flaws included), and delivered across Malaysia. Pay safely with FPX online banking.')
            ->action('Start browsing', route('shop.index'))
            ->line('Tip: tap the ♡ on anything you like to save it. Preloved pieces are one of a kind, so they go fast!')
            ->line($sell.' [Find out how]('.route('sell').').')
            ->salutation('Loved once, loved again — Eleana, EK Preloved');
    }
}
