<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Henrik Johansson',
                'email' => 'henrik.johansson@nordiccloud.se',
                'company' => 'NordicCloud AB',
                'phone' => '+46 8 555 0123',
                'subject' => 'Cloud Migration Assessment',
                'message' => 'Hi NexusCore team, we are a mid-sized SaaS company based in Stockholm looking to migrate our on-premise infrastructure to a multi-cloud setup. We currently run about 40 services on bare metal servers and need help designing a cloud-native architecture. Could we schedule a call to discuss a migration assessment? We are particularly interested in your experience with AWS and Azure deployments in the EU region.',
                'is_read' => true,
            ],
            [
                'name' => 'Sarah Kim',
                'email' => 'sarah.kim@ailab.co.kr',
                'company' => 'AI Lab Co.',
                'phone' => '+82 2 555 0456',
                'subject' => 'AI Engine Platform Demo Request',
                'message' => 'Hello, our machine learning team has been evaluating MLOps platforms and NexusCore AI Engine looks like a strong fit for our needs. We are currently deploying about 15 models in production and struggling with monitoring and automated retraining. Could we get a demo of the AI Engine platform? We would also love to hear about your experience in the healthcare AI space, as we are building diagnostic tools.',
                'is_read' => false,
            ],
            [
                'name' => 'Thomas Müller',
                'email' => 'thomas.m@industrie40.de',
                'company' => 'Industrie 4.0 GmbH',
                'phone' => '+49 89 555 0789',
                'subject' => 'Enterprise Security Compliance Inquiry',
                'message' => 'We are a German manufacturing company subject to both GDPR and ISO 27001 requirements. Our board has mandated a comprehensive security audit of our cloud infrastructure, and we are looking for a partner who can help us achieve compliance while also providing ongoing monitoring. Could you send us information about your security services and pricing for a company of our size (about 500 employees, 3 cloud accounts)?',
                'is_read' => false,
            ],
        ];

        foreach ($messages as $message) {
            ContactMessage::create($message);
        }
    }
}
