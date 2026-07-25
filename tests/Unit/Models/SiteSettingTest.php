<?php

namespace Tests\Unit\Models;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_method_returns_stored_value(): void
    {
        SiteSetting::create(['key' => 'company_name', 'value' => 'NexusCore', 'type' => 'text']);

        $value = SiteSetting::get('company_name');

        $this->assertEquals('NexusCore', $value);
    }

    public function test_set_method_stores_value(): void
    {
        SiteSetting::set('site_tagline', 'AI Infrastructure', 'text');

        $this->assertDatabaseHas('site_settings', [
            'key' => 'site_tagline',
            'value' => 'AI Infrastructure',
            'type' => 'text',
        ]);
    }

    public function test_set_method_updates_existing_value(): void
    {
        SiteSetting::create(['key' => 'logo_url', 'value' => '/old-logo.png', 'type' => 'image']);

        SiteSetting::set('logo_url', '/new-logo.png', 'image');

        $this->assertDatabaseHas('site_settings', [
            'key' => 'logo_url',
            'value' => '/new-logo.png',
        ]);
        $this->assertDatabaseCount('site_settings', 1);
    }

    public function test_get_with_default_returns_default_when_key_not_found(): void
    {
        $value = SiteSetting::get('nonexistent_key', 'default_value');

        $this->assertEquals('default_value', $value);
    }

    public function test_get_returns_null_when_key_not_found_and_no_default(): void
    {
        $value = SiteSetting::get('nonexistent_key');

        $this->assertNull($value);
    }
}
