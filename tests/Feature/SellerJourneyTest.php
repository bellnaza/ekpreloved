<?php

namespace Tests\Feature;

use App\Actions\Orders\CompleteSellerOrder;
use App\Actions\Orders\MarkOrderPaid;
use App\Actions\Orders\PlaceOrder;
use App\Actions\Sellers\ResolvePayout;
use App\Enums\PaymentMethod;
use App\Enums\PayoutStatus;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Enums\SellerStatus;
use App\Filament\Resources\SellerProfiles\Tables\SellerProfilesTable;
use App\Livewire\Seller\ListingForm;
use App\Models\Category;
use App\Models\Payout;
use App\Models\Product;
use App\Models\User;
use App\Services\Wallet;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SellerJourneyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        Storage::fake('public');
        $this->seed(CategorySeeder::class);
        \App\Models\Setting::put('marketplace_enabled', true);
    }

    public function test_when_marketplace_is_off_sell_page_invites_people_to_sell_to_ek(): void
    {
        \App\Models\Setting::put('marketplace_enabled', false);
        $user = User::factory()->create();

        $this->get('/sell')->assertOk()->assertSee('Sell to EK')->assertDontSee('Apply to sell');
        $this->actingAs($user)->get('/sell/apply')->assertRedirect('/sell');
        $this->post('/sell/apply', ['shop_name' => 'Nope Shop'])->assertForbidden();
        $this->get('/seller')->assertRedirect('/sell');
    }

    private function applyAndApprove(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/sell/apply', [
            'shop_name' => 'Kak Ros Closet', 'phone' => '012-345 6789', 'pickup_state' => 'Selangor',
            'bank_name' => 'Maybank', 'bank_account_name' => 'Ros Binti Ali', 'bank_account_no' => '1122 3344 5566', 'agree' => '1',
        ])->assertRedirect('/sell');

        $profile = $user->refresh()->sellerProfile;
        $this->assertSame(SellerStatus::Pending, $profile->status);
        $this->assertSame('112233445566', $profile->bank_account_no); // stored encrypted, digits only
        $this->get('/seller')->assertRedirect('/sell'); // not approved yet

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        SellerProfilesTable::setStatus($profile, SellerStatus::Approved);

        return $user->refresh();
    }

    public function test_full_seller_journey(): void
    {
        $seller = $this->applyAndApprove();
        $this->actingAs($seller)->get('/seller')->assertOk()->assertSee('Kak Ros Closet');

        // List an item with two photos
        Livewire::test(ListingForm::class)
            ->set('title', 'Baju Kurung Pahang Cotton')
            ->set('category_id', Category::where('slug', 'women-baju-kurung')->value('id') ?? Category::whereNotNull('parent_id')->value('id'))
            ->set('description', 'Soft cotton baju kurung, worn twice for Raya. No fading.')
            ->set('condition', 'like_new')
            ->set('size', 'M')
            ->set('price', '60')
            ->set('photos', [UploadedFile::fake()->image('front.jpg', 3000, 4000), UploadedFile::fake()->image('back.jpg', 1200, 1600)])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect('/seller/listings');

        $product = Product::where('title', 'Baju Kurung Pahang Cotton')->firstOrFail();
        $this->assertSame(ProductStatus::PendingReview, $product->status);
        $this->assertSame(6000, $product->price);
        $this->assertCount(2, $product->images);
        [$w] = getimagesize(Storage::disk('public')->path($product->images->first()->path));
        $this->assertLessThanOrEqual(1600, $w); // photos are shrunk

        // Not in the shop until approved
        auth()->logout();
        $this->get('/item/'.$product->slug)->assertNotFound();
        $product->forceFill(['status' => ProductStatus::Active, 'published_at' => now()])->save();
        $this->get('/item/'.$product->slug)->assertOk();

        // Someone buys it
        $address = ['recipient_name' => 'B', 'phone' => '0123456789', 'line1' => '1 Jalan A', 'line2' => null, 'city' => 'Ipoh', 'postcode' => '30000', 'state' => 'Perak', 'country' => 'Malaysia'];
        $order = app(PlaceOrder::class)->handle([$product->id], ['name' => 'B', 'email' => 'b@example.test', 'phone' => '0123456789', 'address' => $address], PaymentMethod::SecurePayFpx, null);
        app(MarkOrderPaid::class)->handle($order);
        $sale = $order->sellerOrders()->first();

        // Seller ships from their sales page
        $this->actingAs($seller)->get('/seller/sales')->assertOk()->assertSee('1 Jalan A');
        $this->post('/seller/sales/'.$sale->id.'/ship', ['courier' => 'J&T Express', 'tracking_no' => 'JT998877'])->assertSessionHas('success');
        $this->assertSame(SellerOrderStatus::Shipped, $sale->refresh()->status);

        // Buyer confirms → earning available → payout
        app(CompleteSellerOrder::class)->handle($sale);
        $wallet = app(Wallet::class);
        $this->assertSame(0, $wallet->pending($seller));
        $this->assertSame($sale->seller_earning, $wallet->available($seller));

        $this->post('/seller/earnings/payout')->assertSessionHas('success');
        $this->post('/seller/earnings/payout')->assertSessionHasErrors('payout'); // no double request
        $payout = Payout::firstOrFail();
        $this->assertSame(0, $wallet->available($seller));
        $this->assertSame('112233445566', $payout->bank_details['account_no']);

        // Admin rejects → money returns; earnings page shows it
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        app(ResolvePayout::class)->reject($payout, 'Account name did not match');
        $this->assertSame(PayoutStatus::Rejected, $payout->refresh()->status);
        $this->assertSame($sale->seller_earning, $wallet->available($seller));
        $this->actingAs($seller)->get('/seller/earnings')->assertOk();
    }

    public function test_seller_cannot_touch_someone_elses_listing_or_sale(): void
    {
        $seller = $this->applyAndApprove();
        $other = Product::create(['title' => 'Not yours', 'category_id' => Category::whereNotNull('parent_id')->value('id'), 'price' => 1000, 'condition' => 'good', 'weight_grams' => 300])
            ->forceFill(['status' => ProductStatus::Active]);
        $other->save();

        $this->actingAs($seller)->get('/seller/listings/'.$other->slug.'/edit')->assertNotFound();
        $this->post('/seller/listings/'.$other->slug.'/withdraw')->assertNotFound();
    }

    public function test_suspended_sellers_items_leave_the_shop(): void
    {
        $seller = $this->applyAndApprove();
        $product = Product::create(['seller_id' => $seller->id, 'title' => 'Linen Shirt', 'category_id' => Category::whereNotNull('parent_id')->value('id'), 'price' => 2000, 'condition' => 'good', 'weight_grams' => 300]);
        auth()->logout();
        $product->forceFill(['status' => ProductStatus::Active, 'published_at' => now()])->save();
        $this->get('/item/'.$product->slug)->assertOk();

        SellerProfilesTable::setStatus($seller->sellerProfile, SellerStatus::Suspended, 'Did not ship');
        auth()->logout(); // look as a shopper (admins can still preview hidden items)

        $this->get('/item/'.$product->slug)->assertNotFound();
        $this->post('/cart/'.$product->slug)->assertSessionHas('error');
    }
}
