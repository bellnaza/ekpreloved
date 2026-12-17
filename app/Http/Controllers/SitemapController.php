<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/** sitemap.xml for Google: shop, categories, live items and info pages (cached 1 hour). */
final class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, function (): string {
            $urls = collect([['loc' => route('home'), 'lastmod' => now()], ['loc' => route('shop.index'), 'lastmod' => now()], ['loc' => route('sell'), 'lastmod' => null]])
                ->merge(Category::active()->get()->map(fn ($c) => ['loc' => route('shop.category', $c), 'lastmod' => $c->updated_at]))
                ->merge(Product::visible()->where('status', '!=', 'sold')->latest('updated_at')->take(5000)->get(['slug', 'updated_at'])->map(fn ($p) => ['loc' => route('product.show', $p), 'lastmod' => $p->updated_at]))
                ->merge(Page::where('is_published', true)->get()->map(fn ($p) => ['loc' => route('page.show', $p->slug), 'lastmod' => $p->updated_at]));

            $body = $urls->map(fn ($u) => '<url><loc>'.e($u['loc']).'</loc>'.($u['lastmod'] ? '<lastmod>'.$u['lastmod']->toAtomString().'</lastmod>' : '').'</url>')->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$body.'</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
