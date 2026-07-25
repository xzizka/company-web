<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Dr. Alex Chen',
                'role' => 'CEO & Founder',
                'bio' => 'Dr. Alex Chen founded NexusCore Technologies in 2019 with a vision to make enterprise cloud infrastructure accessible and intelligent. With a PhD in Distributed Systems from ETH Zurich and previous roles as CTO at two successful SaaS companies, Alex brings deep technical expertise combined with a passion for building products that solve real problems. Under his leadership, NexusCore has grown from a three-person startup to a team of over 120 engineers and consultants serving clients across Europe and North America.',
                'avatar' => 'team/alex-chen.jpg',
                'linkedin' => 'https://linkedin.com/in/alexchen',
                'twitter' => 'https://twitter.com/alexchen_cto',
                'email' => 'alex@nexuscore.io',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Sarah Mitchell',
                'role' => 'Chief Technology Officer',
                'bio' => 'Sarah Mitchell joined NexusCore as CTO in 2021, bringing over 16 years of experience building distributed systems at scale. Previously a Distinguished Engineer at Cloudflare and a senior architect at Amazon Web Services, Sarah has designed and operated systems serving billions of requests per day. She leads NexusCore\'s technical strategy and architecture, with a focus on building reliable, performant platforms that delight customers.',
                'avatar' => 'team/sarah-mitchell.jpg',
                'linkedin' => 'https://linkedin.com/in/sarahmitchell',
                'twitter' => 'https://twitter.com/sarahm_tech',
                'email' => 'sarah.mitchell@nexuscore.io',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Marcus Weber',
                'role' => 'VP of Engineering',
                'bio' => 'Marcus Weber leads NexusCore\'s engineering organization, overseeing product development, quality assurance, and platform reliability. With a background in building engineering teams at Spotify and GitLab, Marcus is known for fostering engineering cultures that balance velocity with quality. He holds a Master\'s degree in Computer Science from TU Munich and is a frequent speaker at engineering leadership conferences.',
                'avatar' => 'team/marcus-weber.jpg',
                'linkedin' => 'https://linkedin.com/in/marcusweber',
                'twitter' => 'https://twitter.com/marcus_weber',
                'email' => 'marcus.weber@nexuscore.io',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Dr. Priya Patel',
                'role' => 'Head of AI Research',
                'bio' => 'Dr. Priya Patel leads NexusCore\'s AI research division, focusing on practical applications of machine learning for infrastructure optimization and developer productivity. With a PhD in Machine Learning from University of Oxford and previous research roles at DeepMind and Microsoft Research, Priya bridges the gap between cutting-edge AI research and production-ready systems. Her team has published multiple papers at NeurIPS and ICML on topics ranging from automated infrastructure tuning to anomaly detection in distributed systems.',
                'avatar' => 'team/priya-patel.jpg',
                'linkedin' => 'https://linkedin.com/in/priyapatel_ml',
                'twitter' => 'https://twitter.com/priya_ml_research',
                'email' => 'priya@nexuscore.io',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'James O\'Brien',
                'role' => 'Director of Cloud Solutions',
                'bio' => 'James O\'Brien leads NexusCore\'s cloud solutions practice, working directly with enterprise clients to design and implement cloud architectures that drive business outcomes. With 14 years of experience in cloud consulting at Accenture and Rackspace, James has helped organizations across finance, healthcare, and retail modernize their infrastructure. He holds AWS Solutions Architect Professional and Google Cloud Professional Architect certifications.',
                'avatar' => 'team/james-obrien.jpg',
                'linkedin' => 'https://linkedin.com/in/jamesobrien_cloud',
                'twitter' => 'https://twitter.com/james_cloud',
                'email' => 'james@nexuscore.io',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Yuki Tanaka',
                'role' => 'Lead Security Architect',
                'bio' => 'Yuki Tanaka leads NexusCore\'s security practice, designing and implementing zero-trust architectures and compliance frameworks for enterprise clients. With a background in offensive security at Mandiant and security architecture at Palo Alto Networks, Yuki brings a attacker\'s mindset to building defensive systems. She holds OSCP, CISSP, and AWS Security Specialty certifications, and is an active contributor to the Cloud Native Security Alliance.',
                'avatar' => 'team/yuki-tanaka.jpg',
                'linkedin' => 'https://linkedin.com/in/yukitanaka_sec',
                'twitter' => 'https://twitter.com/yuki_security',
                'email' => 'yuki@nexuscore.io',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Anna Kowalski',
                'role' => 'Head of Product',
                'bio' => 'Anna Kowalski drives NexusCore\'s product strategy, ensuring that every feature we build delivers measurable value to our customers. With a background in product management at Shopify and Atlassian, Anna combines deep technical understanding with a relentless focus on user experience. She leads a cross-functional product team that works closely with customers, engineering, and design to prioritize and execute on the roadmap.',
                'avatar' => 'team/anna-kowalski.jpg',
                'linkedin' => 'https://linkedin.com/in/annakowalski',
                'twitter' => 'https://twitter.com/anna_product',
                'email' => 'anna@nexuscore.io',
                'is_active' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'David Kim',
                'role' => 'VP of Sales',
                'bio' => 'David Kim leads NexusCore\'s sales organization, building relationships with enterprise clients across Europe and North America. With over a decade of experience in B2B technology sales at HashiCorp and Datadog, David understands the unique challenges that engineering-led organizations face when adopting new infrastructure tools. He is passionate about consultative selling and building long-term partnerships with clients.',
                'avatar' => 'team/david-kim.jpg',
                'linkedin' => 'https://linkedin.com/in/davidkim_sales',
                'twitter' => 'https://twitter.com/david_kim_sales',
                'email' => 'david@nexuscore.io',
                'is_active' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::create($member);
        }
    }
}
