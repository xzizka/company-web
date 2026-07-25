<?php

namespace Database\Seeders;

use App\Models\NewsletterSubscriber;
use Illuminate\Database\Seeder;

class NewsletterSubscriberSeeder extends Seeder
{
    public function run(): void
    {
        $subscribers = [
            [
                'email' => 'lisa.morgan@techstartup.io',
                'name' => 'Lisa Morgan',
                'is_active' => true,
                'subscribed_at' => now()->subDays(45),
            ],
            [
                'email' => 'carlos.rivera@bigcorp.com',
                'name' => 'Carlos Rivera',
                'is_active' => true,
                'subscribed_at' => now()->subDays(30),
            ],
            [
                'email' => 'emma.wilson@designagency.co',
                'name' => 'Emma Wilson',
                'is_active' => true,
                'subscribed_at' => now()->subDays(20),
            ],
            [
                'email' => 'raj.patel@fintech.dev',
                'name' => 'Raj Patel',
                'is_active' => true,
                'subscribed_at' => now()->subDays(10),
            ],
            [
                'email' => 'maria.garcia@enterprise.plc',
                'name' => 'Maria Garcia',
                'is_active' => true,
                'subscribed_at' => now()->subDays(3),
            ],
        ];

        foreach ($subscribers as $subscriber) {
            NewsletterSubscriber::updateOrCreate(
                ['email' => $subscriber['email']],
                $subscriber
            );
        }
    }
}
