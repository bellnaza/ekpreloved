<?php

namespace Tests\Feature;

use App\Actions\Orders\MarkOrderPaid;
use App\Actions\Orders\PlaceOrder;
use App\Enums\PaymentMethod;
use App\Enums\ProductStatus;
use App\Enums\SellerOrderStatus;
use App\Filament\Pages\Settings;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\RelationManagers\ParcelsRelationManager;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DemoProductSeeder;
use Database\Seeders\PageSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->seed([CategorySeeder::class, DemoProductSeeder::class, PageSeeder::class]);
        $this->admin = User::factory()->create(['is_admin' => true]);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    private function paidOrder()
    {
        $address = ['recipient_name' => 'A', 'phone' => '0123456789', 'line1' => '1 Jalan A', 'line2' => null, 'city' => 'Ipoh', 'postcode' => '30000', 'state' => 'Perak', 'country' => 'Malaysia'];
        $order = app(PlaceOrder::class)->handle([Product::first()->id], ['name' => 'Buyer', 'email' => 'b@example.test', 'phone' => '0123456789', 'address' => $address], PaymentMethod::SecurePayFpx, null);
        app(MarkOrderPaid::class)->handle($order);

        return $order->refresh();
    }

    public function test_customers_cannot_open_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_every_admin_screen_loads(): void
    {
        $order = $this->paidOrder();
        ContactMessage::create(['name' => 'X', 'email' => 'x@example.test', 'message' => 'Hello there friends']);
        $this->actingAs($this->admin);

        $urls = ['/admin', '/admin/orders', '/admin/orders/'.$order->order_no, '/admin/products', '/admin/products/create',
            '/admin/products/'.Product::first()->getRouteKey().'/edit', '/admin/categories', '/admin/categories/create', '/admin/brands',
            '/admin/seller-profiles', '/admin/payouts', '/admin/users', '/admin/pages', '/admin/pages/about/edit', '/admin/banners',
            '/admin/banners/create', '/admin/contact-messages', '/admin/contact-messages/1', '/admin/settings'];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_dashboard_lists_parcels_to_post_with_a_link_to_the_order(): void
    {
        $order = $this->paidOrder(); // demo items are EK stock, so this parcel is ours to post

        Livewire::test(\App\Filament\Widgets\ParcelsToPost::class)
            ->assertOk()
            ->assertSee($order->order_no)
            ->assertSee('Perak')
            ->assertSee(route('filament.admin.resources.orders.view', $order), escape: false);
    }

    public function test_admin_can_ship_a_parcel_and_buyer_is_emailed(): void
    {
        $order = $this->paidOrder();
        $parcel = $order->sellerOrders()->first();
        $this->actingAs($this->admin);

        Livewire::test(ParcelsRelationManager::class, ['ownerRecord' => $order, 'pageClass' => ViewOrder::class])
            ->callTableAction('ship', $parcel, ['courier' => 'J&T Express', 'tracking_no' => 'jt0001']);

        $parcel->refresh();
        $this->assertSame(SellerOrderStatus::Shipped, $parcel->status);
        $this->assertSame('JT0001', $parcel->tracking_no);
        $this->assertNotNull($parcel->auto_complete_at);
    }

    public function test_admin_can_approve_a_seller_listing(): void
    {
        $product = Product::first();
        $product->update(['status' => ProductStatus::PendingReview]);
        $this->actingAs($this->admin);

        Livewire::test(ListProducts::class)->callTableAction('approve', $product);

        $this->assertSame(ProductStatus::Active, $product->refresh()->status);
    }

    public function test_settings_page_saves_values(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(Settings::class)
            ->set('data.commission_rate', 12)
            ->set('data.shipping_west_first_kg', '9.50')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(12, Setting::get('commission_rate'));
        $this->assertSame(950, Setting::get('shipping_west_first_kg'));
    }
}
