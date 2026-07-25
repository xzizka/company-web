<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'NexusCore Technologies', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Cloud Infrastructure & AI Platform', 'type' => 'text'],
            ['key' => 'site_description', 'value' => 'NexusCore Technologies helps enterprises build, manage, and secure their cloud infrastructure and AI platforms. Based in Dublin, Ireland, we serve clients across Europe and North America with managed cloud services, AI/ML platforms, and security solutions.', 'type' => 'textarea'],
            ['key' => 'contact_email', 'value' => 'hello@nexuscore.io', 'type' => 'text'],
            ['key' => 'contact_phone', 'value' => '+353 1 555 0199', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'NexusCore Technologies, One Dublin Docklands, Sir John Rogerson\'s Quay, Dublin 2, D02 VY09, Ireland', 'type' => 'textarea'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/nexuscore_io', 'type' => 'url'],
            ['key' => 'social_linkedin', 'value' => 'https://linkedin.com/company/nexuscore-technologies', 'type' => 'url'],
            ['key' => 'social_github', 'value' => 'https://github.com/nexuscore', 'type' => 'url'],
            ['key' => 'newsletter_enabled', 'value' => 'true', 'type' => 'boolean'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
