<?php

namespace Database\Seeders;

use App\Models\Developer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Developer::exists()) return;

        $developer = Developer::create([
            'name' => 'Demo Developer',
            'job_title' => 'Junior Web Developer',
            'skills' => ['HTML', 'PHP', 'Laravel'],
        ]);
        $developer->projects()->create([
            'title' => 'Reading List',
            'description' => 'A small web app for organizing books I want to read.',
            'status' => 'In progress',
        ]);
    }
}
