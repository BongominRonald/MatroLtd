<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_analytics_tag_renders_on_public_pages_when_configured(): void
    {
        config([
            'services.analytics.measurement_id' => 'G-BRX999TEST',
            'services.analytics.enabled' => true,
        ]);

        foreach (['/', '/about', '/login'] as $uri) {
            $response = $this->get($uri);

            $response->assertOk();
            $response->assertSee('https://www.googletagmanager.com/gtag/js?id=G-BRX999TEST', false);
            $response->assertSee('gtag(\'config\', "G-BRX999TEST")', false);
            $response->assertSee('brx:cookieConsentChanged', false);
        }
    }

    public function test_google_analytics_tag_does_not_render_when_missing_or_disabled(): void
    {
        config([
            'services.analytics.measurement_id' => '',
            'services.analytics.enabled' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('https://www.googletagmanager.com/gtag/js', false);

        config([
            'services.analytics.measurement_id' => 'G-BRX999TEST',
            'services.analytics.enabled' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('https://www.googletagmanager.com/gtag/js', false);
    }

    public function test_admin_dashboard_shows_analytics_status_and_excludes_tracking_script(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        config([
            'services.analytics.measurement_id' => 'G-BRX999TEST',
            'services.analytics.enabled' => true,
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk();
        $response->assertSee('Google Analytics 4 (GA4)');
        $response->assertSee('G-BRX999TEST');
        $response->assertSee('Connected');
        $response->assertDontSee('https://www.googletagmanager.com/gtag/js', false);
    }
}
