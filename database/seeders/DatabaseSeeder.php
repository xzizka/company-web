<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            AuthorSeeder::class,
            TagSeeder::class,
            ServiceSeeder::class,
            ProductSeeder::class,
            PricingPlanSeeder::class,
            TestimonialSeeder::class,
            TeamMemberSeeder::class,
            CustomerSeeder::class,
            CareerSeeder::class,
            FaqSeeder::class,
            SiteSettingSeeder::class,
            NewsletterSubscriberSeeder::class,
            ContactMessageSeeder::class,
            BlogArticleSeeder::class,
        ]);
    }
}
