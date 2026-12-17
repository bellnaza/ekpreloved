<?php

use App\Actions\Orders\CancelOrder;
use App\Actions\Orders\CompleteSellerOrder;
use App\Actions\Orders\MarkOrderPaid;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerOrder;
use App\Services\Payments\SecurePayGateway;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
 | cPanel runs `php artisan schedule:run` every minute (docs/DEPLOYMENT-CPANEL.md).
 | Every task here is safe to run twice: each one re-checks state under a lock.
 */

Artisan::command('ek:reconcile-payments', function (SecurePayGateway $gateway, MarkOrderPaid $markPaid, CancelOrder $cancel) {
    // Safety net for missed SecurePay callbacks: ask SecurePay about every unpaid order
    // before it expires, and cancel the ones whose time is up (items go back on sale).
    Order::where('payment_status', PaymentStatus::Pending)->where('created_at', '<', now()->subMinutes(2))->each(function (Order $order) use ($gateway, $markPaid, $cancel) {
        $status = $gateway->queryStatus($order->order_no);
        $data = $status['data'] ?? $status;

        if ($data && SecurePayGateway::isSuccessful($data)) {
            $markPaid->handle($order, $data);
            $this->info("Paid (late): {$order->order_no}");
        } elseif ($order->expires_at?->isPast()) {
            $cancel->handle($order, PaymentStatus::Expired);
            $this->info("Expired: {$order->order_no}");
        }
    });
})->purpose('Confirm late FPX payments and release expired reservations');

Artisan::command('ek:release-stale-reservations', function () {
    // Belt and braces: a Reserved item whose hold ran out with no live order goes back on sale.
    $n = Product::where('status', ProductStatus::Reserved)->where('reserved_until', '<', now()->subMinutes(30))
        ->update(['status' => ProductStatus::Active, 'reserved_until' => null]);
    $this->info("Released {$n} item(s)");
})->purpose('Put items back on sale if a reservation was left behind');

Artisan::command('ek:auto-complete', function (CompleteSellerOrder $complete) {
    SellerOrder::whereIn('status', [SellerOrderStatus::Shipped, SellerOrderStatus::Delivered])
        ->where('auto_complete_at', '<=', now())
        ->each(fn (SellerOrder $so) => $complete->handle($so) && $this->info("Completed parcel #{$so->id}"));
})->purpose('Mark parcels received when the buyer did not respond in time');

Schedule::command('ek:reconcile-payments')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('ek:release-stale-reservations')->hourly();
Schedule::command('ek:auto-complete')->hourly()->withoutOverlapping();
// Shared hosting has no long-running worker: drain the database queue (emails) every minute.
Schedule::command('queue:work --stop-when-empty --max-time=50')->everyMinute()->withoutOverlapping();
Schedule::command('queue:prune-failed --hours=168')->daily();

Artisan::command('ek:make-admin {email} {--name=}', function (string $email) {
    // Creates (or promotes) an admin. The password is typed hidden, never passed on the command line.
    $user = \App\Models\User::where('email', $email)->first();
    $password = $this->secret($user ? 'New password (leave empty to keep current)' : 'Password (min 12 characters)');

    if (! $user && strlen((string) $password) < 12) {
        $this->error('Password must be at least 12 characters.');

        return 1;
    }

    $user ??= new \App\Models\User(['email' => $email, 'name' => $this->option('name') ?: str($email)->before('@')->headline()]);
    if (filled($password)) {
        $user->password = $password;
    }
    $user->forceFill(['is_admin' => true, 'email_verified_at' => $user->email_verified_at ?? now()])->save();

    $this->info("{$email} can now log in at ".url('/admin'));
})->purpose('Create or promote an admin account (e.g. for Eleana)');
