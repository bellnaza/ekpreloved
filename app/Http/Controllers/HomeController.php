<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

final class HomeController extends Controller
{
    public function __invoke(): View
    {
        $withCard = ['images', 'brand'];

        return view('pages.home', [
            'categories' => Category::active()->roots()->orderBy('sort_order')->get(),
            'newArrivals' => Product::visible()->with($withCard)->latest('published_at')->take(8)->get(),
            'featured' => Product::visible()->buyable()->where('is_featured', true)->with($withCard)->latest('published_at')->take(10)->get(),
            'banners' => \App\Models\Banner::live('home_hero')->get(),
            'heroItems' => Product::visible()->buyable()->with($withCard)->latest('published_at')->take(3)->get(),
        ]);
    }
}
