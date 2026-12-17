<?php

namespace Tests\Feature;

use App\Enums\ProductStatus;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DemoProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_categories_and_new_arrivals(): void
    {
        $this->seed([CategorySeeder::class, DemoProductSeeder::class]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Loved once,', false)
            ->assertSee('Household')
            ->assertSee('Floral Midi Wrap Dress');
    }

    public function test_home_page_works_with_an_empty_shop(): void
    {
        $this->seed(CategorySeeder::class);

        $this->get('/')->assertOk()->assertSee('New pieces are on their way');
    }

    public function test_draft_items_are_not_shown_to_shoppers(): void
    {
        $this->seed([CategorySeeder::class, DemoProductSeeder::class]);
        Product::where('title', 'Floral Midi Wrap Dress')->update(['status' => ProductStatus::Draft]);

        $this->get('/')->assertOk()->assertDontSee('Floral Midi Wrap Dress');
    }
}
