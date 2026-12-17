<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Livewire\ShopIndex;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DemoProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ShopAndCartTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CategorySeeder::class, DemoProductSeeder::class]);
    }

    private function dress(): Product
    {
        return Product::where('title', 'Floral Midi Wrap Dress')->firstOrFail();
    }

    public function test_category_page_includes_items_from_subcategories(): void
    {
        $this->get('/shop/women')->assertOk()->assertSee('Floral Midi Wrap Dress')->assertDontSee('Stoneware Mug Set');
    }

    public function test_condition_filter_and_search(): void
    {
        Livewire::test(ShopIndex::class)
            ->set('conditions', ['fair'])
            ->assertSee('Canvas Sneakers')
            ->assertDontSee('Floral Midi Wrap Dress');

        Livewire::test(ShopIndex::class)->set('q', 'zara')->assertSee('Floral Midi Wrap Dress')->assertDontSee('Oxford Cotton Shirt');
    }

    public function test_sold_items_are_hidden_by_default_but_can_be_shown(): void
    {
        Livewire::test(ShopIndex::class)->assertDontSee('Baju Melayu Cekak Musang')
            ->set('hideSold', false)->assertSee('Baju Melayu Cekak Musang');
    }

    public function test_draft_item_page_is_not_found_for_shoppers(): void
    {
        $this->dress()->update(['status' => ProductStatus::Draft]);
        $this->get('/item/floral-midi-wrap-dress')->assertNotFound();
    }

    public function test_guest_can_add_to_cart_but_not_sold_items(): void
    {
        $this->post('/cart/floral-midi-wrap-dress')->assertSessionHas('success');
        $this->get('/cart')->assertSee('Floral Midi Wrap Dress');

        $this->post('/cart/baju-melayu-cekak-musang')->assertSessionHas('error');
        $this->assertSame(1, Cart::first()->items()->count());
    }

    public function test_guest_cart_moves_to_account_on_login(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass-123']);
        $this->post('/cart/floral-midi-wrap-dress');

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass-123'])->assertRedirect('/account');

        $this->assertSame(1, Cart::where('user_id', $user->id)->first()->items()->count());
    }

    public function test_wishlist_requires_login_and_toggles(): void
    {
        $this->post('/wishlist/floral-midi-wrap-dress')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->post('/wishlist/floral-midi-wrap-dress');
        $this->assertTrue($user->wishlist()->whereKey($this->dress()->id)->exists());
        $this->actingAs($user)->post('/wishlist/floral-midi-wrap-dress');
        $this->assertFalse($user->wishlist()->whereKey($this->dress()->id)->exists());
    }

    public function test_signups_are_rate_limited_per_ip(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/register', ['name' => 'Bot', 'email' => 'bot'.$i.'@example.test', 'password' => 'password-123', 'password_confirmation' => 'password-123']);
            auth()->logout();
        }

        $this->post('/register', ['name' => 'Bot', 'email' => 'bot6@example.test', 'password' => 'password-123', 'password_confirmation' => 'password-123'])->assertStatus(429);
    }

    public function test_registration_blocks_bots_with_honeypot(): void
    {
        $data = ['name' => 'Aina', 'email' => 'aina@example.com', 'password' => 'password-123', 'password_confirmation' => 'password-123'];

        $this->post('/register', $data + ['website' => 'spam.example'])->assertSessionHasErrors('website');
        $this->post('/register', $data)->assertRedirect('/account');
        $this->assertDatabaseHas('users', ['email' => 'aina@example.com']);
    }
}
