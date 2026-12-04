<?php

namespace Tests\Feature\Landing;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_landing_has_search_and_social_meta_tags(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Trepstom | Software a la medida y automatización para negocios en Perú</title>', false)
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
            ->assertSee('<meta name="robots" content="index, follow', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/og-trepstom.png').'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<link rel="manifest" href="/site.webmanifest">', false);
    }

    public function test_the_landing_publishes_structured_data_for_the_company_and_its_faqs(): void
    {
        $html = (string) $this->get(route('home'))->getContent();

        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $match));
        $graph = collect(json_decode($match[1], true, flags: JSON_THROW_ON_ERROR)['@graph'])->keyBy('@type');

        $this->assertSame('Trepstom', $graph['ProfessionalService']['name']);
        $this->assertSame('+51998905385', $graph['ProfessionalService']['telephone']);
        $this->assertContains('1200', collect($graph['ProfessionalService']['hasOfferCatalog']['itemListElement'])->pluck('price')->filter()->all());
        $this->assertSame('¿Cuánto cuesta un proyecto?', $graph['FAQPage']['mainEntity'][0]['name']);
        $this->assertArrayHasKey('WebSite', $graph->all());
    }

    public function test_verification_codes_are_only_printed_when_configured(): void
    {
        $this->get(route('home'))->assertDontSee('google-site-verification', false);

        config(['landing.seo.google_verificacion' => 'abc123']);

        $this->get(route('home'))->assertSee('<meta name="google-site-verification" content="abc123">', false);
    }

    public function test_robots_allows_the_landing_and_hides_private_areas_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Allow: /')
            ->assertSee('Disallow: /admin')
            ->assertSee('Disallow: /portal')
            ->assertSee('Sitemap: '.route('seo.sitemap'));
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee("User-agent: *\nDisallow: /\n", false)
            ->assertDontSee('Sitemap:');
    }

    public function test_the_sitemap_lists_the_landing(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('home').'</loc>', false);
    }

    public function test_private_areas_are_not_indexable(): void
    {
        $this->get(route('login'))->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $this->get(route('portal.login'))->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
