<?php

namespace Database\Seeders;

use App\Enums\CategoryType;
use App\Models\Category;
use Illuminate\Database\Seeder;

/** Starting category tree (docs/FRONTEND.md §3.1). Editable later in the admin panel. */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Women' => [CategoryType::Clothing, ['Tops', 'Dresses', 'Bottoms', 'Baju Kurung & Modest', 'Outerwear', 'Shoes', 'Bags & Accessories']],
            'Men' => [CategoryType::Clothing, ['Tops', 'Bottoms', 'Baju Melayu', 'Outerwear', 'Shoes', 'Accessories']],
            'Kids' => [CategoryType::Clothing, ['Baby (0–2y)', 'Girls (3–12y)', 'Boys (3–12y)', 'Kids Shoes', 'Toys & Books']],
            'Household' => [CategoryType::Household, ['Kitchen & Dining', 'Home Décor', 'Furniture', 'Bedding & Linen', 'Storage', 'Appliances']],
        ];

        $rootOrder = 0;
        foreach ($tree as $rootName => [$type, $children]) {
            $root = Category::firstOrCreate(
                ['slug' => str($rootName)->slug()],
                ['name' => $rootName, 'type' => $type, 'sort_order' => $rootOrder++, 'is_featured' => true],
            );

            foreach ($children as $i => $childName) {
                Category::firstOrCreate(
                    ['slug' => str($rootName.' '.$childName)->slug()],
                    ['name' => $childName, 'parent_id' => $root->id, 'type' => $type, 'sort_order' => $i],
                );
            }
        }
    }
}
