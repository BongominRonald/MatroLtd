<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(route('login'), false);
        $response->assertSee(route('register'), false);
    }

    public function test_homepage_displays_authenticated_user_and_sign_out(): void
    {
        $user = User::factory()->create([
            'name' => 'edrine_buyer',
            'email' => 'buyer@matroltd.com',
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('edrine_buyer');
        $response->assertSee('buyer@matroltd.com');
        $response->assertSee(route('logout'), false);
    }

    public function test_login_and_register_pages_render_design_one_portal(): void
    {
        $loginPage = $this->get('/login');
        $loginPage->assertStatus(200);
        $loginPage->assertSee('Login');
        $loginPage->assertSee('Register');
        $loginPage->assertSee('Back to Homepage');
        $loginPage->assertSee(route('home'), false);
        $loginPage->assertDontSee('Login | Signup Animation');

        $registerPage = $this->get('/register');
        $registerPage->assertStatus(200);
        $registerPage->assertSee('container active', false);
        $registerPage->assertSee('Back to Homepage');
    }

    public function test_users_can_register_and_sign_in(): void
    {
        $registerResponse = $this->postJson('/register', [
            'username' => 'edrine_user',
            'email' => 'edrine@example.com',
            'password' => 'StrongPass#2026',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('username', 'edrine_user');

        $this->assertDatabaseHas('users', [
            'name' => 'edrine_user',
            'email' => 'edrine@example.com',
        ]);

        $loginResponse = $this->postJson('/login', [
            'username' => 'edrine_user',
            'password' => 'StrongPass#2026',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('username', 'edrine_user');

        $this->assertAuthenticated();
    }

    public function test_authenticated_users_can_sign_out(): void
    {
        $user = User::factory()->create([
            'name' => 'ronald_user',
        ]);

        $response = $this->actingAs($user)->postJson('/logout');

        $response->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertGuest();
    }

    public function test_authenticated_user_account_portal_renders_without_errors(): void
    {
        $user = User::factory()->create([
            'name' => 'client_buyer',
            'email' => 'client@buyer.com',
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/');
        $response->assertOk();
        $response->assertSee('id="agroviaAccountModal"', false);
        $response->assertSee('client_buyer');
        $response->assertSee('Verified Commodity Buyer');
        $response->assertSee('data-bs-target="#agroviaAccountModal"', false);

        // Regular user accessing /account redirects to /#account without error
        $accountRedirect = $this->actingAs($user)->get('/account');
        $accountRedirect->assertRedirect(route('home').'#account');
    }

    public function test_admin_user_account_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'name' => 'admin_user',
            'email' => 'admin@matro.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/account');
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_seo_metadata_structured_data_and_sitemap_xml_render_correctly(): void
    {
        config(['services.google.site_verification' => 'gsc-test-token-12345']);

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<link rel="canonical"', false);
        $home->assertSee('property="og:title"', false);
        $home->assertSee('name="twitter:card"', false);
        $home->assertSee('name="google-site-verification" content="gsc-test-token-12345"', false);
        $home->assertSee('application/ld+json', false);
        $home->assertSee('38.471.480/0001-41', false);

        $robots = $this->get('/robots.txt');
        $robots->assertStatus(200);
        $robots->assertSee('Sitemap: '.url('/sitemap.xml'), false);
        $robots->assertSee('Disallow: /admin', false);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $sitemap->assertSee('<urlset', false);
        $sitemap->assertSee(route('login'), false);
        $sitemap->assertSee(route('register'), false);
    }

    public function test_admin_can_edit_hero_section_text_and_content(): void
    {
        $admin = User::factory()->create([
            'name' => 'hero_admin',
            'email' => 'hero-admin@matro.com',
            'role' => 'admin',
        ]);

        // Visiting /admin/hero-slides auto-seeds default slides if empty
        $indexResponse = $this->actingAs($admin)->get(route('admin.hero-slides.index'));
        $indexResponse->assertOk();

        $slide = HeroSlide::first();
        $this->assertNotNull($slide);

        $updateResponse = $this->actingAs($admin)->put(route('admin.hero-slides.update', $slide), [
            'eyebrow' => 'Custom Admin Eyebrow Text',
            'title' => 'Custom Admin Hero Headline',
            'title_highlight' => 'Highlighted Phrase',
            'description' => 'Custom admin lead paragraph description for the hero banner.',
            'primary_cta_text' => 'Custom Primary Button',
            'primary_cta_url' => '#products',
            'secondary_cta_text' => 'Custom Secondary Button',
            'secondary_cta_url' => '#rfq-desk',
            'image' => 'img/banner-shipping.jpg',
            'sort_order' => 1,
            'is_active' => '1',
            'stat_values' => ['25,000+ MT', '100% SGS'],
            'stat_labels' => ['Export Volume', 'Lab Verified'],
        ]);

        $updateResponse->assertRedirect(route('admin.hero-slides.index'));

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee('Custom Admin Eyebrow Text');
        $homeResponse->assertSee('Custom Admin Hero Headline');
        $homeResponse->assertSee('Highlighted Phrase');
        $homeResponse->assertSee('Custom admin lead paragraph description for the hero banner.');
        $homeResponse->assertSee('Custom Primary Button');
        $homeResponse->assertSee('25,000+ MT');
    }

    public function test_offline_page_and_service_worker_render_correctly(): void
    {
        $offline = $this->get('/offline');
        $offline->assertStatus(200);
        $offline->assertSee('Offline Mode Active');
        $offline->assertSee('Browsing Offline');
        $offline->assertSee('+55 11 95835-3433');

        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('/sw.js');
        $home->assertSee('icon-192x192.png');
        $home->assertSee('icon-512x512.png');
    }

    public function test_google_merchant_feed_renders_valid_xml_with_updated_commodity_prices(): void
    {
        $this->seed();

        $feed = $this->get('/merchant-feed.xml');
        $feed->assertStatus(200);
        $feed->assertHeader('Content-Type', 'application/xml; charset=utf-8');
        $feed->assertSee('<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">', false);
        $feed->assertSee('<g:id>', false);
        $feed->assertSee('750.00 USD', false); // Green Mung Beans
        $feed->assertSee('7850.00 USD', false); // Arabica Coffee
        $feed->assertSee('1100.00 USD', false); // Corn Oil
        $feed->assertSee('<g:availability>in_stock</g:availability>', false);
        $feed->assertSee('BRX AGRO GLOBAL', false);

        // Test aliases
        $alias1 = $this->get('/google-merchant.xml');
        $alias1->assertRedirect('/merchant-feed.xml');
        $alias2 = $this->get('/feeds/google-merchant.xml');
        $alias2->assertRedirect('/merchant-feed.xml');

        // Test Return & Refund policy compliance page
        $returnPolicy = $this->get('/return-policy');
        $returnPolicy->assertStatus(200);
        $returnPolicy->assertSee('Return', false);
    }

    public function test_homepage_renders_top_selling_commodities_in_hero_and_google_adsense(): void
    {
        $this->seed();

        $response = $this->get('/');
        $response->assertStatus(200);

        // Verify commodities in catalog and hero
        $response->assertSee('Sugar ICUMSA 45');
        $response->assertSee('Sunflower Oil');
        $response->assertSee('Soybean Oil');
        $response->assertSee('Corn Oil');
        $response->assertSee('Palm Oil');
        $response->assertSee('Brazilian Long Grain White Rice');

        // Verify Hero Slide for Top-Selling Commodities
        $response->assertSee('Top-Selling Sugar, Edible Oils &');
        $response->assertSee('Brazilian Long Grain Rice');

        // Verify Google AdSense
        $response->assertSee('pagead2.googlesyndication.com/pagead/js/adsbygoogle.js', false);
        $response->assertSee('google-adsense-account', false);
        $response->assertSee('ca-pub-2252067205687343', false);
        $response->assertSee('adsbygoogle', false);
        $response->assertSee('Advertisement');
    }

    public function test_trade_desk_safeguard_suppresses_dispatch_when_disabled(): void
    {
        config(['services.company.disable_trade_desk_dispatch' => true]);

        $response = $this->postJson(route('checkout.store'), [
            'customer_name' => 'Safeguard Test Buyer',
            'customer_email' => 'safeguard@example.com',
            'channel' => 'both',
            'items' => [
                [
                    'name' => 'Refined Cane Sugar (ICUMSA 45)',
                    'price' => 465,
                    'qty' => 5,
                ],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'channel' => 'both',
        ]);
    }

    public function test_ads_txt_route_renders_valid_google_adsense_authorized_seller_declaration(): void
    {
        $response = $this->get('/ads.txt');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $response->assertSee('google.com, pub-2252067205687343, DIRECT, f08c47fec0942fa0', false);
    }

    public function test_offline_routes_serve_pwa_offline_page_successfully(): void
    {
        $offlineResp = $this->get('/offline');
        $offlineResp->assertStatus(200);
        $offlineResp->assertHeader('Content-Type', 'text/html; charset=utf-8');
        $offlineResp->assertSee('Offline Mode');

        $offlineHtmlResp = $this->get('/offline.html');
        $offlineHtmlResp->assertStatus(200);
        $offlineHtmlResp->assertHeader('Content-Type', 'text/html; charset=utf-8');
        $offlineHtmlResp->assertSee('Offline Mode');
    }

    public function test_footer_social_channels_render_working_actions_and_optional_external_profiles(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertSee('https://wa.me/5511958353433', false);
        $response->assertSee('copyWeChatId()', false);
        $response->assertSee('bi-wechat', false);
        $response->assertSee('openTradeDeskInbox()', false);
        $response->assertSee('mailto:brxagroglobal@gmail.com', false);
        $response->assertSee('handleEmailContactClick()', false);
        $response->assertSee('#rfq-desk', false);

        $response->assertDontSee('linkedin.com/company/brxagroglobal', false);
        $response->assertDontSee('x.com/brxagroglobal', false);
        $response->assertDontSee('youtube.com/@brxagroglobal', false);

        config([
            'services.social.linkedin' => 'https://www.linkedin.com/company/test-brx',
            'services.social.instagram' => 'https://www.instagram.com/test_brx',
        ]);

        $configuredResp = $this->get('/');
        $configuredResp->assertStatus(200);
        $configuredResp->assertSee('https://www.linkedin.com/company/test-brx', false);
        $configuredResp->assertSee('bi-linkedin', false);
        $configuredResp->assertSee('https://www.instagram.com/test_brx', false);
        $configuredResp->assertSee('bi-instagram', false);
    }
}
