<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Page;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InfoPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_pages_render_and_unpublished_ones_are_hidden(): void
    {
        $this->seed(PageSeeder::class);

        foreach (['about', 'how-to-sell', 'shipping', 'returns', 'faq', 'terms', 'privacy'] as $slug) {
            $this->get('/page/'.$slug)->assertOk();
        }

        Page::where('slug', 'faq')->update(['is_published' => false]);
        $this->get('/page/faq')->assertNotFound();
    }

    public function test_page_body_cannot_run_scripts(): void
    {
        Page::create(['title' => 'X', 'slug' => 'x', 'body' => '<p onclick="alert(1)">Hi</p><script>alert(2)</script><a href="javascript:alert(3)">l</a>']);

        $this->get('/page/x')->assertOk()->assertSee('Hi')
            ->assertDontSee('onclick', false)->assertDontSee('<script>alert(2)', false)->assertDontSee('javascript:', false);
    }

    public function test_contact_form_saves_message_and_blocks_bots(): void
    {
        Notification::fake();
        $data = ['name' => 'Siti', 'email' => 'siti@example.test', 'message' => 'Is the baju kurung still available?'];

        $this->post('/contact', $data + ['website' => 'x'])->assertSessionHasErrors('website');
        $this->post('/contact', $data)->assertSessionHas('success');

        $this->assertSame(1, ContactMessage::count());
    }

    public function test_announcement_bar_shows_the_admin_setting(): void
    {
        \App\Models\Setting::put('announcement', 'Raya sale: 20% off kurung');
        $this->get('/')->assertSee('Raya sale: 20% off kurung');

        \App\Models\Setting::put('announcement', null); // what the Settings form saves for an empty box
        $this->get('/')->assertDontSee('Raya sale')->assertDontSee('Free shipping on orders above');
    }

    public function test_reset_link_works_even_when_logged_in(): void
    {
        $user = \App\Models\User::factory()->create();
        $url = '/reset-password/some-token?email='.urlencode($user->email);

        $this->actingAs($user)->get($url)->assertRedirect(url($url));
        $this->assertGuest();
        $this->get($url)->assertOk();
    }

    public function test_new_customers_get_a_welcome_email(): void
    {
        \Illuminate\Support\Facades\Notification::fake();

        $this->post('/register', ['name' => 'Siti Aminah', 'email' => 'siti@example.test', 'password' => 'password-123', 'password_confirmation' => 'password-123']);

        $user = \App\Models\User::where('email', 'siti@example.test')->firstOrFail();
        \Illuminate\Support\Facades\Notification::assertSentTo($user, \App\Notifications\WelcomeToEk::class, function ($n) use ($user) {
            $html = (string) $n->toMail($user)->render();

            return str_contains($html, 'Hi Siti,') && str_contains($html, 'Send them to us');
        });
    }

    public function test_a_removed_customer_can_register_again_with_the_same_email(): void
    {
        $old = \App\Models\User::factory()->create(['email' => 'back@example.test']);
        $old->delete();

        $this->post('/register', ['name' => 'Back Again', 'email' => 'back@example.test', 'password' => 'password-123', 'password_confirmation' => 'password-123'])
            ->assertSessionHasNoErrors();

        $this->assertSame('removed-'.$old->id.'-back@example.test', \App\Models\User::withTrashed()->find($old->id)->email);
        $this->assertAuthenticated();
    }

    public function test_live_banners_show_on_the_home_page(): void
    {
        \App\Models\Banner::insert([
            ['title' => 'Raya collection is here', 'cta_label' => 'Shop Raya', 'cta_url' => '/shop', 'is_active' => true, 'ends_at' => null, 'position' => 'home_hero', 'sort_order' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Old sale', 'cta_label' => null, 'cta_url' => null, 'is_active' => true, 'ends_at' => now()->subDay(), 'position' => 'home_hero', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->get('/')->assertSee('Raya collection is here')->assertSee('Shop Raya')->assertDontSee('Old sale');
    }
}
