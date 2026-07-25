<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'TechVentures GmbH',
                'industry' => 'Technology',
                'website' => 'https://techventures.example.com',
                'logo' => 'customers/techventures.png',
                'description' => 'TechVentures GmbH is a Berlin-based software company developing enterprise collaboration tools. With over 500 employees and clients in 30 countries, they rely on NexusCore to manage their multi-cloud infrastructure across AWS and Azure.',
                'sort_order' => 1,
            ],
            [
                'name' => 'GlobalFinance Corp',
                'industry' => 'Financial Services',
                'website' => 'https://globalfinance.example.com',
                'logo' => 'customers/globalfinance.png',
                'description' => 'GlobalFinance Corp is a multinational financial services firm headquartered in London. They use NexusCore Shield to maintain compliance across SOC2, PCI DSS, and FCA regulatory requirements while managing critical trading infrastructure.',
                'sort_order' => 2,
            ],
            [
                'name' => 'HealthAI Systems',
                'industry' => 'Healthcare',
                'website' => 'https://healthai.example.com',
                'logo' => 'customers/healthai.png',
                'description' => 'HealthAI Systems develops AI-powered diagnostic tools for medical imaging. Based in Dublin, they leverage NexusCore AI Engine to deploy and monitor ML models processing over 2 million medical images daily, all within HIPAA-compliant infrastructure.',
                'sort_order' => 3,
            ],
            [
                'name' => 'RetailPro International',
                'industry' => 'Retail',
                'website' => 'https://retailpro.example.com',
                'logo' => 'customers/retailpro.png',
                'description' => 'RetailPro International operates e-commerce platforms for major European retail brands. With NexusCore Cloud, they manage infrastructure handling 50,000+ concurrent users during peak shopping seasons with 99.99% uptime.',
                'sort_order' => 4,
            ],
            [
                'name' => 'DataFlow Analytics',
                'industry' => 'Analytics',
                'website' => 'https://dataflow.example.com',
                'logo' => 'customers/dataflow.png',
                'description' => 'DataFlow Analytics provides real-time business intelligence platforms for enterprise clients. Their data processing pipelines, managed through NexusCore, process over 10TB of data daily with sub-second query response times.',
                'sort_order' => 5,
            ],
            [
                'name' => 'GreenEnergy Solutions',
                'industry' => 'Energy',
                'website' => 'https://greenenergy.example.com',
                'logo' => 'customers/greenenergy.png',
                'description' => 'GreenEnergy Solutions manages smart grid infrastructure across Northern Europe. They use NexusCore\'s managed services to monitor and control IoT devices and processing systems that optimize energy distribution for over 2 million households.',
                'sort_order' => 6,
            ],
            [
                'name' => 'EduTech Global',
                'industry' => 'Education',
                'website' => 'https://edutech.example.com',
                'logo' => 'customers/edutech.png',
                'description' => 'EduTech Global delivers cloud-based learning management systems to universities and corporate training departments worldwide. NexusCore helps them scale infrastructure to support over 1 million concurrent learners during peak exam periods.',
                'sort_order' => 7,
            ],
            [
                'name' => 'ManufacturingPlus',
                'industry' => 'Manufacturing',
                'website' => 'https://manufacturingplus.example.com',
                'logo' => 'customers/manufacturingplus.png',
                'description' => 'ManufacturingPlus combines IoT sensor data with AI-driven predictive maintenance for industrial equipment. NexusCore provides the cloud infrastructure and ML platform that powers their real-time monitoring across 200+ manufacturing facilities.',
                'sort_order' => 8,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['slug' => Str::slug($customer['name'])],
                array_merge($customer, [
                    'slug' => Str::slug($customer['name']),
                    'is_active' => true,
                ])
            );
        }
    }
}
