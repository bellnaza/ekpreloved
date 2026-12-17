<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // One cart instance per request
        $this->app->scoped(CartService::class);
    }

    public function boot(): void
    {
        // Older MySQL/MariaDB on shared hosting: keep indexed text columns under the 1000-byte key limit.
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);

        // Category menu is on every page: cache it for 10 minutes.
        View::composer('components.layout.header', fn ($view) => $view->with('cartCount', app(CartService::class)->count()));

        View::composer(['components.layout.header', 'components.layout.mobile-menu'], function ($view): void {
            // Cache plain arrays: Laravel 13 refuses to unserialize Eloquent models from cache.
            $view->with('navCategories', Cache::remember('nav-categories', 600, fn () => Category::active()->roots()
                ->with(['children' => fn ($q) => $q->active()])
                ->orderBy('sort_order')
                ->get()
                ->map(fn (Category $c) => [
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'children' => $c->children->map(fn (Category $k) => ['name' => $k->name, 'slug' => $k->slug])->all(),
                ])
                ->all()));
        });
    }
}
