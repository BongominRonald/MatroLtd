<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    public function test_public_content_pages_render_successfully(): void
    {
        $pages = [
            '/about',
            '/export-process',
            '/quality-compliance',
            '/faq',
            '/privacy-policy',
            '/terms',
            '/insights',
            '/insights/brazil-soybean-export-guide',
            '/insights/icumsa-45-sugar-explained',
            '/insights/brazilian-arabica-coffee-quality',
        ];

        foreach ($pages as $page) {
            $response = $this->get($page);

            $response->assertOk();
            $response->assertSee('BRX AGRO GLOBAL', false);
            $response->assertSee('CNPJ: 38.471.480/0001-41');
            $response->assertSee('&copy; 2026', false);
        }
    }

    public function test_sitemap_includes_public_content_pages(): void
    {
        $sitemap = $this->get('/sitemap.xml');

        $sitemap->assertOk();
        $sitemap->assertSee(route('about'), false);
        $sitemap->assertSee(route('export.process'), false);
        $sitemap->assertSee(route('quality.compliance'), false);
        $sitemap->assertSee(route('faq'), false);
        $sitemap->assertSee(route('privacy'), false);
        $sitemap->assertSee(route('terms'), false);
        $sitemap->assertSee(route('insights.index'), false);
        $sitemap->assertSee(route('insights.soybean'), false);
        $sitemap->assertSee(route('insights.sugar'), false);
        $sitemap->assertSee(route('insights.coffee'), false);
    }
}
