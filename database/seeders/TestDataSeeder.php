<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing users
        $admin = User::where('email', 'admin@intranet.com')->first();
        $manager = User::where('email', 'manager@intranet.com')->first();
        $user = User::where('email', 'user@intranet.com')->first();

        // Create test documents
        Document::create([
            'title' => 'Company Policy Document',
            'path' => '/documents/company-policy.pdf',
            'user_id' => $admin->id,
        ]);

        Document::create([
            'title' => 'Employee Handbook',
            'path' => '/documents/employee-handbook.pdf',
            'user_id' => $manager->id,
        ]);

        Document::create([
            'title' => 'Safety Guidelines',
            'path' => '/documents/safety-guidelines.pdf',
            'user_id' => $user->id,
        ]);

        Document::create([
            'title' => 'Project Requirements',
            'path' => '/documents/project-requirements.pdf',
            'user_id' => $admin->id,
        ]);

        Document::create([
            'title' => 'Meeting Minutes',
            'path' => '/documents/meeting-minutes.pdf',
            'user_id' => $manager->id,
        ]);

        // Create test announcements
        Announcement::create([
            'title' => 'Welcome to the New Intranet System',
            'description' => 'We are excited to announce the launch of our new company intranet system. This will improve communication and collaboration across all departments.',
            'user_id' => $admin->id,
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'Office Hours Update',
            'description' => 'Starting next week, our office hours will be 9:00 AM to 5:00 PM, Monday through Friday.',
            'user_id' => $manager->id,
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'Team Building Event',
            'description' => 'Join us for our monthly team building event this Friday at 3:00 PM in the conference room.',
            'user_id' => $user->id,
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'System Maintenance Notice',
            'description' => 'The intranet system will be under maintenance this Sunday from 2:00 AM to 4:00 AM.',
            'user_id' => $admin->id,
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'New Employee Onboarding',
            'description' => 'Welcome our new team members! Please help them get familiar with our processes and systems.',
            'user_id' => $manager->id,
            'status' => 'published',
        ]);
    }
}