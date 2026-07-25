<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Senior Cloud Engineer',
                'department' => 'Engineering',
                'location' => 'Remote (Europe)',
                'type' => 'Full-time',
                'description' => '<p>We are looking for a Senior Cloud Engineer to join our growing cloud infrastructure team. In this role, you will design, build, and operate cloud infrastructure for our clients and internal platforms, working with cutting-edge technologies across AWS, Azure, and Google Cloud.</p>

<p>You will work closely with our solutions architects and client engineering teams to deliver scalable, secure, and cost-effective cloud solutions. This is a hands-on role where you will write infrastructure as code, build CI/CD pipelines, implement monitoring and alerting, and troubleshoot complex distributed systems.</p>

<p>The ideal candidate has deep experience with Kubernetes, Terraform, and at least one major cloud provider, combined with strong communication skills and a passion for helping teams adopt cloud-native practices.</p>',
                'requirements' => [
                    '5+ years of experience in cloud infrastructure or DevOps roles',
                    'Deep expertise with AWS, Azure, or Google Cloud (multi-cloud experience preferred)',
                    'Strong proficiency with Kubernetes and container orchestration',
                    'Experience with Infrastructure as Code (Terraform, Pulumi, or CloudFormation)',
                    'Solid understanding of networking, security, and identity management',
                    'Experience with CI/CD pipelines and GitOps workflows',
                    'Excellent communication and collaboration skills',
                ],
                'benefits' => [
                    'Competitive salary with equity options',
                    'Fully remote with flexible working hours',
                    'Annual learning and development budget of €3,000',
                    'Conference attendance and speaking opportunities',
                    'Health insurance and pension contributions',
                    '30 days paid annual leave',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'AI/ML Engineer',
                'department' => 'AI Research',
                'location' => 'Dublin, Ireland',
                'type' => 'Full-time',
                'description' => '<p>NexusCore is seeking an AI/ML Engineer to join our AI Research team and help build the next generation of our AI Engine platform. You will work on problems spanning model training orchestration, real-time inference optimization, and automated machine learning pipelines.</p>

<p>This role combines software engineering with machine learning expertise. You will design and implement ML infrastructure components, build data and feature pipelines, develop model serving infrastructure, and work closely with our research scientists to bring cutting-edge algorithms into production systems. You will also contribute to our open-source tools and publish technical blog posts about your work.</p>

<p>We are looking for someone who is equally comfortable writing production Python and debugging a Kubernetes cluster, and who is passionate about making machine learning accessible and reliable at scale.</p>',
                'requirements' => [
                    '3+ years of experience in ML engineering or MLOps roles',
                    'Strong programming skills in Python and experience with ML frameworks (PyTorch, TensorFlow)',
                    'Experience building and operating ML pipelines in production',
                    'Familiarity with container orchestration (Kubernetes) and cloud platforms',
                    'Understanding of model serving, monitoring, and drift detection',
                    'Experience with feature stores and experiment tracking tools',
                    'MS or PhD in Computer Science, Machine Learning, or related field is a plus',
                ],
                'benefits' => [
                    'Competitive salary with equity options',
                    'Access to GPU compute resources for personal research',
                    'Annual conference and publication budget',
                    'Flexible hybrid working (3 days in Dublin office)',
                    'Health insurance and pension contributions',
                    '30 days paid annual leave',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'DevOps Engineer',
                'department' => 'Engineering',
                'location' => 'Remote (Europe)',
                'type' => 'Full-time',
                'description' => '<p>We are hiring a DevOps Engineer to help build and maintain the internal infrastructure and deployment systems that power NexusCore\'s products and services. You will work on building scalable CI/CD pipelines, managing Kubernetes clusters, and implementing infrastructure automation across our multi-cloud environment.</p>

<p>This role is ideal for someone who enjoys building reliable systems and has a strong opinion about how things should work. You will be responsible for our internal developer experience, tooling, and platform reliability, ensuring that our engineering team can ship code quickly and confidently.</p>

<p>You will also contribute to client engagements, helping our consulting team design and implement DevOps practices for enterprise clients. This includes everything from pipeline design and infrastructure automation to observability setup and incident response planning.</p>',
                'requirements' => [
                    '3+ years of experience in DevOps, SRE, or platform engineering roles',
                    'Strong experience with Kubernetes (EKS, AKS, or GKE)',
                    'Proficiency with CI/CD tools (GitHub Actions, GitLab CI, or Jenkins)',
                    'Experience with Infrastructure as Code (Terraform preferred)',
                    'Familiarity with observability tools (Prometheus, Grafana, ELK stack)',
                    'Scripting skills in Bash, Python, or Go',
                    'Experience with GitOps workflows (ArgoCD or Flux)',
                ],
                'benefits' => [
                    'Competitive salary with equity options',
                    'Fully remote with flexible working hours',
                    'Annual learning and development budget of €2,500',
                    'Home office setup allowance',
                    'Health insurance and pension contributions',
                    '30 days paid annual leave',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Security Analyst',
                'department' => 'Security',
                'location' => 'Dublin, Ireland',
                'type' => 'Full-time',
                'description' => '<p>NexusCore is looking for a Security Analyst to join our growing security practice. You will work as part of the team responsible for NexusCore Shield, our security and compliance platform, as well as providing security consulting services to enterprise clients across Europe.</p>

<p>In this role, you will conduct security assessments of cloud infrastructure and container environments, monitor security events and respond to incidents, develop automated remediation policies, and help clients achieve compliance with frameworks including SOC2, HIPAA, GDPR, and PCI DSS. You will also contribute to the development of our security platform\'s detection rules, response playbooks, and compliance reporting features.</p>

<p>The ideal candidate has hands-on experience with cloud security, understands the unique challenges of securing cloud-native and Kubernetes environments, and can communicate technical risks clearly to both engineering teams and executive stakeholders.</p>',
                'requirements' => [
                    '3+ years of experience in information security, with focus on cloud security',
                    'Experience with AWS, Azure, or GCP security services and best practices',
                    'Knowledge of Kubernetes security (Pod Security Standards, network policies, RBAC)',
                    'Familiarity with compliance frameworks (SOC2, HIPAA, GDPR, PCI DSS)',
                    'Experience with security tooling (Falco, OPA, Trivy, or similar)',
                    'Security certifications (CISSP, OSCP, or AWS Security Specialty) are a plus',
                    'Strong analytical and communication skills',
                ],
                'benefits' => [
                    'Competitive salary with equity options',
                    'Flexible hybrid working (3 days in Dublin office)',
                    'Certification reimbursement program',
                    'Annual conference and training budget',
                    'Health insurance and pension contributions',
                    '30 days paid annual leave',
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($jobs as $job) {
            Career::updateOrCreate(
                ['slug' => Str::slug($job['title'])],
                array_merge($job, [
                    'slug' => Str::slug($job['title']),
                ])
            );
        }
    }
}
