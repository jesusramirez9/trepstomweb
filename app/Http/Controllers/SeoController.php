<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * robots.txt y sitemap.xml generados con la URL del entorno (APP_URL).
 */
class SeoController extends Controller
{
    /**
     * Fuera de producción se bloquea todo, para que Google no indexe copias de prueba.
     */
    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? [
                'User-agent: *',
                'Allow: /',
                'Disallow: /admin',
                'Disallow: /portal',
                'Disallow: /archivos',
                'Disallow: /login',
                'Disallow: /forgot-password',
                'Disallow: /reset-password',
                '',
                'Sitemap: '.route('seo.sitemap'),
            ]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $lastModified = date('Y-m-d', max(
            (int) filemtime(config_path('landing.php')),
            (int) filemtime(resource_path('views/landing.blade.php')),
        ));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .'  <url>'."\n"
            .'    <loc>'.e(route('home')).'</loc>'."\n"
            .'    <lastmod>'.$lastModified.'</lastmod>'."\n"
            .'    <changefreq>monthly</changefreq>'."\n"
            .'    <priority>1.0</priority>'."\n"
            .'  </url>'."\n"
            .'</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
