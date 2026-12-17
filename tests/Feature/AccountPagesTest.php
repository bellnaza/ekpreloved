<?php

namespace Tests\Feature;

use App\Actions\Orders\MarkOrderPaid;
use App\Actions\Orders\PlaceOrder;
use App\Enums\PaymentMethod;
use App\Enums\SellerOrderStatus;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DemoProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_see_every_account_page_and_confirm_receipt(): void
    {
        Notification::fake();
        $this->seed([CategorySeeder::class, DemoProductSeeder::class]);
        $user = User::factory()->create();
        $address = ['recipient_name' => 'A', 'phone' => '0123456789', 'line1' => '1 Jalan A', 'line2' => null, 'city' => 'Ipoh', 'postcode' => '30000', 'state' => 'Perak', 'country' => 'Malaysia'];
        $order = app(PlaceOrder::class)->handle([Product::first()->id], ['name' => 'A', 'email' => $user->email, 'phone' => '0123456789', 'address' => $address], PaymentMethod::SecurePayFpx, $user);
        app(MarkOrderPaid::class)->handle($order);
        $parcel = $order->sellerOrders()->first();
        $parcel->forceFill(['status' => SellerOrderStatus::Shipped, 'courier' => 'J&T', 'tracking_no' => 'JT123'])->save();

        $this->actingAs($user);
        foreach (['/account', '/account/orders', '/account/saved', '/account/addresses', '/account/profile'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/account/orders/'.$order->order_no)->assertOk()->assertSee('JT123')->assertSee("I've received it", false);

        $this->post(route('account.parcels.received', $parcel))->assertRedirect();
        $this->assertSame(SellerOrderStatus::Completed, $parcel->refresh()->status);

        // Someone else's order stays private
        $this->actingAs(User::factory()->create())->get('/account/orders/'.$order->order_no)->assertNotFound();
    }
}
