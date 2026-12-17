<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $paths = [
            '/',
            '/roofing',
            '/siding',
            '/general-contracting',
            '/new-construction',
            '/remodeling',
            '/decks',
            '/restoration',
            '/snow-removal',
            '/our-work',
            '/about',
            '/contact',
            '/privacy',
        ];

        $base = rtrim(config('app.url'), '/');
        $urls = collect($paths)
            ->map(function (string $path) use ($base) {
                $loc = $path === '/' ? $base.'/' : $base.$path;

                return "  <url>\n    <loc>{$loc}</loc>\n  </url>";
            })
            ->implode("\n");

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
{$urls}
</urlset>
XML;

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
