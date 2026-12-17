<?php

namespace Tests\Feature;

use App\Actions\Orders\CompleteSellerOrder;
use App\Actions\Orders\MarkOrderPaid;
use App\Actions\Orders\PlaceOrder;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\WalletType;
use App\Livewire\Checkout;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Payments\SecurePayGateway;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DemoProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class CheckoutAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    private array $contact = [
        'name' => 'Aina Test', 'email' => 'aina@example.test', 'phone' => '0123456789',
        'address' => ['recipient_name' => 'Aina Test', 'phone' => '0123456789', 'line1' => '1 Jalan A', 'line2' => null, 'city' => 'Shah Alam', 'postcode' => '40000', 'state' => 'Selangor', 'country' => 'Malaysia'],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CategorySeeder::class, DemoProductSeeder::class]);
        Notification::fake();
        config(['services.securepay' => ['uid' => 'uid-123', 'auth_token' => 'auth-abc', 'checksum_token' => 'sum-xyz', 'sandbox' => true]]);
    }

    private function product(string $slug): Product
    {
        return Product::where('slug', $slug)->firstOrFail();
    }

    private function place(array $slugs, ?User $user = null): Order
    {
        $ids = collect($slugs)->map(fn ($s) => $this->product($s)->id)->all();

        return app(PlaceOrder::class)->handle($ids, $this->contact, PaymentMethod::SecurePayFpx, $user);
    }

    /** Builds a callback body signed the way verifyPayload() expects. */
    private function signed(array $payload): array
    {
        ksort($payload);

        return $payload + ['checksum' => hash_hmac('sha256', implode('|', $payload), 'sum-xyz')];
    }

    public function test_placing_an_order_reserves_items_and_totals_are_server_side(): void
    {
        $order = $this->place(['floral-midi-wrap-dress']);

        $this->assertSame(4500, $order->subtotal);
        $this->assertSame(800, $order->shipping_total); // West Malaysia, first kg
        $this->assertSame(5300, $order->grand_total);
        $this->assertSame(ProductStatus::Reserved, $this->product('floral-midi-wrap-dress')->status);
        $this->assertMatchesRegularExpression('/^EK\d{4}-\d{4}$/', $order->order_no);
    }

    public function test_the_same_item_cannot_be_bought_twice(): void
    {
        $this->place(['floral-midi-wrap-dress']);

        $this->expectException(ValidationException::class);
        $this->place(['floral-midi-wrap-dress']);
    }

    public function test_request_checksum_follows_securepay_field_order(): void
    {
        $order = $this->place(['floral-midi-wrap-dress']);
        $fields = app(SecurePayGateway::class)->paymentFields($order);

        $expected = hash_hmac('sha256', implode('|', [
            'aina@example.test', 'Aina Test', '0123456789', route('payment.securepay.callback'), $order->order_no,
            'EK Preloved order '.$order->order_no, route('payment.securepay.return'), '53.00', 'uid-123',
        ]), 'sum-xyz');

        $this->assertSame($expected, $fields['checksum']);
        $this->assertSame('53.00', $fields['transaction_amount']);
    }

    public function test_valid_callback_marks_paid_once_and_sells_items(): void
    {
        $order = $this->place(['floral-midi-wrap-dress']);
        $body = $this->signed(['order_number' => $order->order_no, 'payment_status' => 'true', 'fpx_debit_auth_code' => '00', 'transaction_amount' => '53.00', 'payment_id' => 'SP1']);

        $this->post('/payment/securepay/callback', $body)->assertOk();
        $this->post('/payment/securepay/callback', $body)->assertOk(); // SecurePay retries — must not double count

        $order->refresh();
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(1, $order->payments()->count());
        $this->assertSame(ProductStatus::Sold, $this->product('floral-midi-wrap-dress')->status);
    }

    public function test_callback_with_bad_checksum_or_wrong_amount_is_ignored(): void
    {
        $order = $this->place(['floral-midi-wrap-dress']);

        $forged = ['order_number' => $order->order_no, 'payment_status' => 'true', 'fpx_debit_auth_code' => '00', 'checksum' => 'nope'];
        $this->post('/payment/securepay/callback', $forged)->assertStatus(400);

        $cheap = $this->signed(['order_number' => $order->order_no, 'payment_status' => 'true', 'fpx_debit_auth_code' => '00', 'transaction_amount' => '1.00']);
        $this->post('/payment/securepay/callback', $cheap)->assertOk();

        $this->assertSame(PaymentStatus::Pending, $order->refresh()->payment_status);
    }

    public function test_failed_payment_releases_items(): void
    {
        $order = $this->place(['floral-midi-wrap-dress']);
        $body = $this->signed(['order_number' => $order->order_no, 'payment_status' => 'false', 'fpx_debit_auth_code' => '51', 'transaction_amount' => '53.00']);

        $this->post('/payment/securepay/callback', $body)->assertOk();

        $this->assertSame(OrderStatus::Cancelled, $order->refresh()->status);
        $this->assertSame(ProductStatus::Active, $this->product('floral-midi-wrap-dress')->status);
    }

    public function test_reconcile_job_catches_missed_callbacks_and_expires_old_orders(): void
    {
        $late = $this->place(['floral-midi-wrap-dress']);
        $expired = $this->place(['oxford-cotton-shirt']);
        Order::query()->update(['created_at' => now()->subMinutes(5)]);
        $expired->forceFill(['expires_at' => now()->subMinute()])->save();

        Http::fake([
            '*/status/'.$late->order_no => Http::response(['data' => ['payment_status' => true, 'fpx_debit_auth_code' => '00']]),
            '*' => Http::response(['data' => ['payment_status' => false]]),
        ]);

        $this->artisan('ek:reconcile-payments')->assertSuccessful();

        $this->assertSame(PaymentStatus::Paid, $late->refresh()->payment_status);
        $this->assertSame(OrderStatus::Cancelled, $expired->refresh()->status);
        $this->assertSame(ProductStatus::Active, $this->product('oxford-cotton-shirt')->status);
    }

    public function test_seller_earning_is_pending_until_parcel_completes(): void
    {
        $seller = User::factory()->create();
        $seller->sellerProfile()->create(['shop_name' => 'Kak Ros Closet', 'username' => 'kakros', 'commission_rate' => 15])->forceFill(['status' => 'approved'])->save();
        $this->product('floral-midi-wrap-dress')->update(['seller_id' => $seller->id]);

        $order = $this->place(['floral-midi-wrap-dress']);
        app(MarkOrderPaid::class)->handle($order, ['payment_status' => 'true']);

        $parcel = $order->sellerOrders()->first();
        // RM45 - 15% commission (RM6.75) + RM8 shipping the seller pays the courier
        $this->assertSame(4500 - 675 + 800, $parcel->seller_earning);
        $this->assertSame($parcel->seller_earning, (int) $seller->walletTransactions()->where('type', WalletType::SalePending)->sum('amount'));

        $parcel->forceFill(['status' => SellerOrderStatus::Shipped])->save();
        app(CompleteSellerOrder::class)->handle($parcel);
        app(CompleteSellerOrder::class)->handle($parcel); // idempotent

        $this->assertSame(0, (int) $seller->walletTransactions()->where('type', WalletType::SalePending)->sum('amount'));
        $this->assertSame($parcel->seller_earning, (int) $seller->walletTransactions()->where('type', WalletType::SaleReleased)->sum('amount'));
        $this->assertSame(OrderStatus::Completed, $order->refresh()->status);
    }

    public function test_checkout_page_places_order_and_redirects_to_payment(): void
    {
        $this->post('/cart/floral-midi-wrap-dress');

        Livewire::test(Checkout::class)
            ->set('name', 'Aina Test')->set('email', 'aina@example.test')->set('phone', '012-345 6789')
            ->set('line1', '1 Jalan A')->set('city', 'Shah Alam')->set('postcode', '40000')->set('state', 'Sabah')
            ->call('placeOrder')
            ->assertRedirectContains('/checkout/pay/');

        $this->assertSame(4500 + 1500, Order::first()->grand_total); // East Malaysia rate
    }

    public function test_order_page_needs_a_valid_signature(): void
    {
        $order = $this->place(['floral-midi-wrap-dress']);

        $this->get('/order/'.$order->order_no)->assertForbidden();
        $this->get(URL::signedRoute('order.status', $order))->assertOk()->assertSee($order->order_no);
    }
}
