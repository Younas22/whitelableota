<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index(Request $request)
    {
        // Always https (site sits behind Cloudflare) on whichever host was requested.
        $base = 'https://' . $request->getHost();

        $urls = [
            ['loc' => $base . '/',        'lastmod' => null, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => $base . '/blogs',   'lastmod' => null, 'changefreq' => 'daily',  'priority' => '0.8'],
            ['loc' => $base . '/contact', 'lastmod' => null, 'changefreq' => 'yearly', 'priority' => '0.5'],
        ];

        $posts = BlogPost::published()
            ->latest('published_at')
            ->get(['slug', 'updated_at', 'published_at']);

        foreach ($posts as $post) {
            $date = $post->updated_at ?? $post->published_at;
            $urls[] = [
                'loc'        => $base . '/' . $post->slug,
                'lastmod'    => $date ? $date->toAtomString() : null,
                'changefreq' => 'monthly',
                'priority'   => '0.7',
            ];
        }

        if ($posts->isNotEmpty()) {
            $latest = $posts->max('published_at');
            $urls[1]['lastmod'] = $latest ? $latest->toAtomString() : null;
        }

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
            if ($u['lastmod']) {
                $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
