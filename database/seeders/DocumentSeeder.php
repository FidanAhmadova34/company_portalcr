<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        // Create documents directory if it doesn't exist
        if (!Storage::disk('public')->exists('documents')) {
            Storage::disk('public')->makeDirectory('documents');
        }

        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run UserSeeder first.');
            return;
        }

        $documents = [
            [
                'title' => 'Company Policy Manual',
                'content' => 'This document contains the company policies and procedures.',
                'extension' => 'pdf'
            ],
            [
                'title' => 'Employee Handbook',
                'content' => 'Welcome to our company! This handbook contains important information.',
                'extension' => 'pdf'
            ],
            [
                'title' => 'Meeting Minutes - Q1 2024',
                'content' => 'Minutes from the Q1 2024 quarterly meeting.',
                'extension' => 'docx'
            ],
            [
                'title' => 'Project Proposal Template',
                'content' => 'Template for creating new project proposals.',
                'extension' => 'docx'
            ],
            [
                'title' => 'Budget Report 2024',
                'content' => 'Annual budget report for 2024.',
                'extension' => 'xlsx'
            ]
        ];

        foreach ($documents as $doc) {
            $filename = strtolower(str_replace(' ', '-', $doc['title'])) . '.' . $doc['extension'];
            $path = 'documents/' . $filename;
            
            // Create a dummy file
            Storage::disk('public')->put($path, $doc['content']);
            
            Document::create([
                'title' => $doc['title'],
                'path' => $path,
                'user_id' => $users->random()->id,
            ]);
        }

        $this->command->info('Documents seeded successfully!');
    }
}