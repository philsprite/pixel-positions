<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employer;
use App\Models\Job;
use App\Models\Tag;
use App\Models\User;

class HardcodedSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::create(['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'password' => bcrypt('password')]);
        $user2 = User::create(['name' => 'Bob Smith', 'email' => 'bob@example.com', 'password' => bcrypt('password')]);
        $user3 = User::create(['name' => 'Charlie Brown', 'email' => 'charlie@example.com', 'password' => bcrypt('password')]);
        $user4 = User::create(['name' => 'David Wilson', 'email' => 'david@example.com', 'password' => bcrypt('password')]);
        $user5 = User::create(['name' => 'Eric Davids', 'email' => 'eric@example.com', 'password' => bcrypt('password')]);
        $user6 = User::create(['name' => 'Fiona Green', 'email' => 'fiona@example.com', 'password' => bcrypt('password')]);
        $user7 = User::create(['name' => 'George Harris', 'email' => 'george@example.com', 'password' => bcrypt('password')]);
        $user8 = User::create(['name' => 'Hannah Lee', 'email' => 'hannah@example.com', 'password' => bcrypt('password')]);

        $discord = Employer::create(['name' => 'Discord', 'logo' => 'storage/logos/discord-logo.jpg', 'user_id' => $user1->id]);
        $sphinx = Employer::create(['name' => 'SPHINX Computer Vertriebs-GmbH', 'logo' => 'storage/logos/sphinx-logo.png', 'user_id' => $user2->id]);
        $amd = Employer::create(['name' => 'AMD', 'logo' => 'storage/logos/amd-logo.webp', 'user_id' => $user3->id]);
        $nvidia = Employer::create(['name' => 'NVIDIA', 'logo' => 'storage/logos/nvidia-logo.png', 'user_id' => $user4->id]);
        $walmart = Employer::create(['name' => 'Walmart', 'logo' => 'storage/logos/walmart-logo.png', 'user_id' => $user5->id]);
        $goldmansachs = Employer::create(['name' => 'Goldman Sachs', 'logo' => 'storage/logos/GoldmanSachs-logo.svg.png', 'user_id' => $user6->id]);
        $tesla = Employer::create(['name' => 'Tesla', 'logo' => 'storage/logos/tesla-logo.png', 'user_id' => $user7->id]);
        $microsoft = Employer::create(['name' => 'Microsoft', 'logo' => 'storage/logos/microsoft-logo.png', 'user_id' => $user8->id]);

        $tags = ['Laravel', 'PHP', 'JavaScript', 'React', 'Vue', 'CSS', 'HTML', 'MySQL', 'PostgreSQL', 'AWS', 'Cybersecurity', 'C++', 'C', 'CUDA', 'GPU', 
                 'AI', 'Machine Learning', 'Python', 'Docker', 'Kubernetes', 'DevOps', 'Embedded Systems', 'DirectX', 'OpenGL', 'Communication', 'Leadership', 
                 'Content Creation', 'Marketing', 'Finance', 'Analysis', 'Business', 'Maintenance', 'Cleaning', 'Automotive', 'Electric Vehicles'];
        foreach ($tags as $tagName) {
            Tag::firstOrCreate(['name' => $tagName]);
        }

        $jobs = [
            [
                'title' => 'Senior Laravel Developer',
                'salary' => 120000,
                'description' => 'We are looking for a Senior Laravel Developer to join our team at Discord.',
                'location' => 'Remote',
                'schedule' => 'Full-time',
                'featured' => true,
                'tags' => ['Laravel', 'PHP', 'MySQL', 'AWS'],
                'category' => 'Web Development',
                'employer_id' => $discord->id,
            ],
            [
                'title' => 'Frontend Engineer (React)',
                'salary' => 95000,
                'description' => 'Build amazing user interfaces using React at Discord.',
                'location' => 'San Francisco, CA',
                'schedule' => 'Full-time',
                'featured' => false,
                'tags' => ['JavaScript', 'React', 'CSS', 'HTML'],
                'category' => 'Web Development',
                'employer_id' => $discord->id,
            ],
            [
                'title' => 'Backend Developer',
                'salary' => 110000,
                'description' => 'Join SPHINX Computer Vertriebs-GmbH as a Backend Developer.',
                'location' => 'Berlin, Germany',
                'schedule' => 'Full-time',
                'featured' => true,
                'tags' => ['PHP', 'MySQL', 'AWS'],
                'category' => 'Web Development',
                'employer_id' => $sphinx->id,
            ],
            [
                'title' => 'Full Stack Developer',
                'salary' => 73000,
                'description' => 'Work on both frontend and backend at SPHINX.',
                'location' => 'Munich, Germany',
                'schedule' => 'Full-time',
                'featured' => false,
                'tags' => ['PHP', 'MySQL', 'AWS'],
                'category' => 'Web Development',
                'employer_id' => $sphinx->id,
            ],
            [
                'title' => 'GPU Software Engineer',
                'salary' => 130000,
                'description' => 'Develop cutting-edge software for AMD GPUs.',
                'location' => 'Austin, TX',
                'schedule' => 'Full-time',
                'featured' => true,
                'tags' => ['C++', 'CUDA', 'GPU'],
                'category' => 'Embedded',
                'employer_id' => $amd->id,
            ],
            [
                'title' => 'Firmware Engineer',
                'salary' => 23000,
                'description' => 'Work on low-level firmware for AMD hardware.',
                'location' => 'Austin, TX',
                'schedule' => 'Part-time',
                'featured' => false,
                'tags' => ['C', 'Embedded Systems'],
                'category' => 'Embedded',
                'employer_id' => $amd->id,
            ],
            [
                'title' => 'AI Research Engineer',
                'salary' => 90000,
                'description' => 'Develop AI models and algorithms at NVIDIA.',
                'location' => 'Santa Clara, CA',
                'schedule' => 'Full-time',
                'featured' => true,
                'tags' => ['AI', 'Machine Learning', 'Python'],
                'category' => 'AI/ML',
                'employer_id' => $nvidia->id,
            ],
            [
                'title' => 'Graphics Programmer',
                'salary' => 75000,
                'description' => 'Work on real-time graphics and shaders at NVIDIA.',
                'location' => 'Santa Clara, CA',
                'schedule' => 'Full-time',
                'featured' => false,
                'tags' => ['C++', 'DirectX', 'OpenGL'],
                'category' => 'Graphic Development',
                'employer_id' => $nvidia->id,
            ],
            [
                'title' => 'DevOps Engineer',
                'salary' => 115000,
                'description' => 'Maintain infrastructure and pipelines at NVIDIA.',
                'location' => 'Remote',
                'schedule' => 'Full-time',
                'featured' => false,
                'tags' => ['AWS', 'Docker', 'Kubernetes'],
                'category' => 'DevOps',
                'employer_id' => $nvidia->id,
            ],
            [
                'title' => 'Junior PHP Developer',
                'salary' => 85000,
                'description' => 'Assist in backend development at Discord.',
                'location' => 'Remote',
                'schedule' => 'Full-time',
                'featured' => false,
                'tags' => ['PHP', 'Laravel', 'MySQL'],
                'category' => 'Web Development',
                'employer_id' => $discord->id,
            ],
            [
                'title' => 'Cybersecurity Manager',
                'salary' => 125000,
                'description' => 'Lead cybersecurity initiatives at Walmart.',
                'location' => 'Bentonville, AR',
                'schedule' => 'Full-time',
                'featured' => true,
                'tags' => ['Cybersecurity', 'AWS', 'Leadership', 'Communication'],
                'category' => 'Management',
                'employer_id' => $walmart->id,
            ],
            [
                'title' => 'Social Media Manager',
                'salary' => 25000,
                'description' => 'Manage social media campaigns at Walmart.',
                'location' => 'Bentonville, AR',
                'schedule' => 'Part-time',
                'featured' => false,
                'tags' => ['Content Creation', 'Marketing', 'Communication', 'Leadership'],
                'category' => 'Management',
                'employer_id' => $walmart->id,
            ],
            [
                'title' => 'Project Manager',
                'salary' => 49800,
                'description' => 'Oversee project development at Walmart.',
                'location' => 'Bentonville, AR',
                'schedule' => 'Full-time',
                'featured' => false,
                'tags' => ['Leadership', 'Communication'],
                'category' => 'Management',
                'employer_id' => $walmart->id,
            ],
            [
                'title' => 'Financial Analyst',
                'salary' => 30000,
                'description' => 'Analyze financial data at Goldman Sachs.',
                'location' => 'New York, NY',
                'schedule' => 'Part-time',
                'featured' => true,
                'tags' => ['Finance', 'Analysis'],
                'category' => 'Other',
                'employer_id' => $goldmansachs->id,
            ],
            [
                'title' => 'Investment Banking Associate',
                'salary' => 42040,
                'description' => 'Work on investment banking deals at Goldman Sachs.',
                'location' => 'New York, NY',
                'schedule' => 'Full-time',
                'featured' => false,
                'tags' => ['Finance', 'Business'],
                'category' => 'Other',
                'employer_id' => $goldmansachs->id,
            ],
            [
                'title' => 'Manager of Financial Planning',
                'salary' => 130000,
                'description' => 'Lead financial planning strategies at Goldman Sachs.',
                'location' => 'New York, NY',
                'schedule' => 'Full-time',
                'featured' => true,
                'tags' => ['Finance', 'Leadership', 'Management'],
                'category' => 'Management',
                'employer_id' => $goldmansachs->id,
            ],
            [
                'title' => 'Janitor',
                'salary' => 22000,
                'description' => 'Maintain cleanliness at Tesla facilities.',
                'location' => 'Fremont, CA',
                'schedule' => 'Part-time',
                'featured' => false,
                'tags' => ['Maintenance', 'Cleaning'],
                'category' => 'Other',
                'employer_id' => $tesla->id,
            ],
            [
                'title' => 'Electric Vehicle Technician',
                'salary' => 60000,
                'description' => 'Service and repair electric vehicles at Tesla.',
                'location' => 'Fremont, CA',
                'schedule' => 'Full-time',
                'featured' => true,
                'tags' => ['Automotive', 'Electric Vehicles', 'Maintenance'],
                'category' => 'Other',
                'employer_id' => $tesla->id,
            ],
            [
                'title' => 'Intern - Software Development',
                'salary' => 30000,
                'description' => 'Join NVIDIA as a Software Development Intern.',
                'location' => 'Santa Clara, CA',
                'schedule' => 'Part-time',
                'featured' => false,
                'tags' => ['C++', 'Python', 'AI'],
                'category' => 'Web Development',
                'employer_id' => $nvidia->id,
            ]
        ];

        foreach ($jobs as $jobData) {
            $tagsToAttach = $jobData['tags'];
            unset($jobData['tags']);
            $job = Job::create($jobData);

            foreach ($tagsToAttach as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $job->tags()->attach($tag);
            }
        }
    }
}
