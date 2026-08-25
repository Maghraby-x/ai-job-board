<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@jobboard.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $categoryNames = [
            'Programming',
            'Cyber Security',
            'Data Analysis',
            'Data Science',
            'Design',
            'Marketing',
            'Customer Support',
        ];

        $categories = collect($categoryNames)->mapWithKeys(function ($name) {
            $category = Category::firstOrCreate(['name' => $name]);
            return [$name => $category];
        });

        $deadline = now()->addMonths(6)->toDateString();

        $jobs = [
            [
                'title' => 'Data Analyst',
                'description' => 'Analyze business data, build dashboards, identify trends, and communicate actionable insights to stakeholders.',
                'required_skills' => 'Excel, Power BI, SQL, Python',
                'category' => 'Data Analysis',
                'location' => 'Cairo',
                'work_type' => 'Hybrid',
                'salary' => 14000,
            ],
            [
                'title' => 'SOC Analyst',
                'description' => 'Monitor security alerts, investigate suspicious activity, analyze logs, and support incident response operations.',
                'required_skills' => 'SIEM, Splunk, Wireshark, Networking, Linux',
                'category' => 'Cyber Security',
                'location' => 'Smart Village',
                'work_type' => 'On-site',
                'salary' => 16000,
            ],
            [
                'title' => 'Network Engineer',
                'description' => 'Configure, maintain, monitor, and troubleshoot enterprise network infrastructure and connectivity.',
                'required_skills' => 'CCNA, VLAN, OSPF, STP, Cisco',
                'category' => 'Cyber Security',
                'location' => 'Giza',
                'work_type' => 'On-site',
                'salary' => 15000,
            ],
            [
                'title' => 'Laravel Developer',
                'description' => 'Build secure web applications and REST APIs using Laravel, PHP, and relational databases.',
                'required_skills' => 'PHP, Laravel, MySQL, REST API',
                'category' => 'Programming',
                'location' => 'Remote',
                'work_type' => 'Remote',
                'salary' => 18000,
            ],
            [
                'title' => 'Frontend Developer',
                'description' => 'Create responsive, accessible, and user-friendly web interfaces for modern applications.',
                'required_skills' => 'HTML, CSS, JavaScript, Bootstrap',
                'category' => 'Programming',
                'location' => 'Alexandria',
                'work_type' => 'Remote',
                'salary' => 13000,
            ],
            [
                'title' => 'AI Engineer Intern',
                'description' => 'Support machine learning experiments, prepare datasets, evaluate models, and integrate AI features into applications.',
                'required_skills' => 'Python, Machine Learning, Pandas, Scikit-learn',
                'category' => 'Data Science',
                'location' => 'New Cairo',
                'work_type' => 'Hybrid',
                'salary' => 9000,
            ],
            [
                'title' => 'Cyber Security Analyst',
                'description' => 'Analyze threats, investigate incidents, track indicators of compromise, and improve defensive security controls.',
                'required_skills' => 'Cyber Security, SIEM, Incident Response, Linux, Networking',
                'category' => 'Cyber Security',
                'location' => 'Cairo',
                'work_type' => 'Hybrid',
                'salary' => 18000,
            ],
        ];

        foreach ($jobs as $data) {
            $categoryName = $data['category'];
            unset($data['category']);

            JobPost::updateOrCreate(
                ['title' => $data['title']],
                array_merge($data, [
                    'category_id' => $categories[$categoryName]->id,
                    'application_deadline' => $deadline,
                    'admin_id' => $admin->id,
                ])
            );
        }
    }
}
