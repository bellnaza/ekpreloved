<?php

namespace Database\Seeders;

use App\Enums\AgeGroup;
use App\Enums\Condition;
use App\Enums\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/** Demo listings with illustrated placeholder photos — local development only. */
class DemoProductSeeder extends Seeder
{
    public function run(): void
    {
        // [category slug, title, brand, condition, size, age group, colour, price RM, original RM|null, image, status]
        $items = [
            ['women-dresses', 'Floral Midi Wrap Dress', 'Zara', 'like_new', 'M', 'women', 'Dusty pink', 45, 159, 'dress', 'active'],
            ['women-baju-kurung-modest', 'Baju Kurung Moden Satin', 'Jovian', 'good', 'L', 'women', 'Olive', 60, 289, 'kurung', 'active'],
            ['women-tops', 'Linen Button Blouse', 'Uniqlo', 'good', 'S', 'women', 'Cream', 22, 79, 'tshirt', 'active'],
            ['women-bags-accessories', 'Leather Tote Bag', 'Charles & Keith', 'like_new', null, 'women', 'Tan', 85, 239, 'bag', 'active'],
            ['women-shoes', 'Block Heel Sandals', 'Vincci', 'good', 'EU 38', 'women', 'Nude', 30, 99, 'shoes', 'active'],
            ['women-dresses', 'Pleated Maxi Dress', 'H&M', 'new_with_tags', 'S', 'women', 'Sage green', 55, 149, 'dress', 'active'],
            ['men-tops', 'Oxford Cotton Shirt', 'Padini', 'like_new', 'L', 'men', 'Light blue', 28, 99, 'tshirt', 'active'],
            ['men-baju-melayu', 'Baju Melayu Cekak Musang', 'Jakel', 'good', 'XL', 'men', 'Maroon', 70, 260, 'kurung', 'sold'],
            ['men-shoes', 'Canvas Sneakers', 'Converse', 'fair', 'UK 9', 'men', 'White', 35, 259, 'shoes', 'active'],
            ['kids-baby-0-2y', 'Cotton Romper Set (3 pcs)', 'Mothercare', 'like_new', '6–9M', 'baby', 'Pastel', 25, 89, 'romper', 'active'],
            ['kids-girls-3-12y', 'Tulle Party Dress', null, 'good', '5–6Y', 'girls', 'Blush', 30, null, 'dress', 'active'],
            ['kids-boys-3-12y', 'Graphic Tee Bundle', 'Cotton On Kids', 'good', '7–8Y', 'boys', 'Mixed', 18, 70, 'tshirt', 'active'],
            ['kids-kids-shoes', 'Velcro School Shoes', 'Bata', 'good', 'Kids 12', 'kids', 'Black', 15, 59, 'shoes', 'active'],
            ['kids-baby-0-2y', 'Baby Kurung Raya Set', null, 'new_with_tags', '12–18M', 'baby', 'Lilac', 35, null, 'romper', 'active'],
            ['household-kitchen-dining', 'Stoneware Mug Set of 4', 'IKEA', 'like_new', null, 'none', 'Sand', 32, 79, 'mug', 'active'],
            ['household-home-decor', 'Ceramic Bud Vase', null, 'good', null, 'none', 'Off-white', 20, null, 'vase', 'active'],
            ['household-home-decor', 'Rattan Table Lamp', 'Mr DIY', 'good', null, 'none', 'Natural', 48, 129, 'lamp', 'active'],
            ['household-furniture', 'Solid Wood Dining Chair', null, 'fair', null, 'none', 'Walnut', 65, null, 'chair', 'active'],
            ['household-kitchen-dining', 'Glass Storage Jars (6)', 'Lock&Lock', 'new_with_tags', null, 'none', 'Clear', 40, 99, 'mug', 'active'],
            ['women-outerwear', 'Knit Cardigan', 'Mango', 'like_new', 'M', 'women', 'Oat', 38, 169, 'tshirt', 'active'],
        ];

        foreach ($items as $i => [$cat, $title, $brand, $condition, $size, $age, $colour, $price, $original, $image, $status]) {
            $product = Product::create([
                'category_id' => Category::where('slug', $cat)->value('id'),
                'brand_id' => $brand ? Brand::firstOrCreate(['name' => $brand])->id : null,
                'sku' => sprintf('EKP-%06d', $i + 1),
                'title' => $title,
                'description' => "Preloved {$title}, cleaned and checked by EK Preloved.",
                'condition' => Condition::from($condition),
                'flaws' => $condition === 'fair' ? 'Light marks on the surface — see last photo.' : null,
                'size' => $size,
                'age_group' => AgeGroup::from($age),
                'colour' => $colour,
                'price' => $price * 100,
                'original_price' => $original ? $original * 100 : null,
                'status' => ProductStatus::from($status),
                'is_featured' => $i % 5 === 0,
                'published_at' => now()->subHours($i * 7),
            ]);

            foreach ([1, 2] as $n) {
                $product->images()->create(['path' => "demo/{$image}-{$n}.svg", 'sort_order' => $n - 1, 'width' => 600, 'height' => 750]);
            }
        }
    }
}
