<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Dr. Elena Vasquez',
                'email' => 'elena@nexuscore.io',
                'role' => 'Chief Technology Officer',
                'bio' => 'Dr. Elena Vasquez brings over 18 years of experience in distributed systems and cloud architecture. She previously led infrastructure teams at AWS and holds a PhD in Computer Science from MIT. Elena is passionate about making enterprise technology accessible and driving innovation in cloud-native development.',
                'linkedin' => 'https://linkedin.com/in/drelenavasquez',
                'twitter' => 'https://twitter.com/elena_vasquez',
                'sort_order' => 1,
            ],
            [
                'name' => 'Marcus Thompson',
                'email' => 'marcus@nexuscore.io',
                'role' => 'Principal Cloud Architect',
                'bio' => 'Marcus Thompson is a seasoned cloud architect with deep expertise in multi-cloud deployments and Kubernetes orchestration. Before joining NexusCore, he spent a decade at Google Cloud helping Fortune 500 companies migrate to cloud-native architectures. He holds multiple AWS and GCP certifications.',
                'linkedin' => 'https://linkedin.com/in/marcusthompson',
                'twitter' => 'https://twitter.com/marcus_arch',
                'sort_order' => 2,
            ],
            [
                'name' => 'Priya Sharma',
                'email' => 'priya@nexuscore.io',
                'role' => 'Head of AI Research',
                'bio' => 'Priya Sharma leads NexusCore\'s AI research division, focusing on practical applications of machine learning in enterprise infrastructure. With a background in computational neuroscience from Stanford and previous roles at DeepMind, she bridges the gap between cutting-edge AI research and real-world deployment.',
                'linkedin' => 'https://linkedin.com/in/priyasharma_ai',
                'twitter' => 'https://twitter.com/priya_ml',
                'sort_order' => 3,
            ],
            [
                'name' => 'James O\'Brien',
                'email' => 'james@nexuscore.io',
                'role' => 'Director of Engineering',
                'bio' => 'James O\'Brien oversees NexusCore\'s engineering teams and product development lifecycle. With 15 years of experience building high-performance engineering organizations, he has a track record of delivering enterprise software at scale. He previously held senior engineering roles at Stripe and Twilio.',
                'linkedin' => 'https://linkedin.com/in/jamesobrien_eng',
                'twitter' => 'https://twitter.com/james_obrien_dev',
                'sort_order' => 4,
            ],
        ];

        foreach ($authors as $author) {
            Author::updateOrCreate(
                ['slug' => Str::slug($author['name'])],
                array_merge($author, [
                    'slug' => Str::slug($author['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
