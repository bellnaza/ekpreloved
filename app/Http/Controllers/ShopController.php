<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

final class ShopController extends Controller
{
    public function index(): View
    {
        return view('pages.shop.index', ['category' => null]);
    }

    public function category(Category $category): View
    {
        abort_unless($category->is_active, 404);

        return view('pages.shop.index', ['category' => $category]);
    }
}
