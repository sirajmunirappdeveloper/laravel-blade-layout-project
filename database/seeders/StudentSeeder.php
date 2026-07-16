<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::create([
            'name' => 'Ali',
            'email' => 'ali@gmail.com',
            'age' => 21,
            'course' => 'Laravel',
        ]);

        Student::create([
            'name' => 'Ahmed',
            'email' => 'ahmed@gmail.com',
            'age' => 22,
            'course' => 'PHP',
        ]);

        Student::create([
            'name' => 'Usman',
            'email' => 'usman@gmail.com',
            'age' => 20,
            'course' => 'Laravel',
        ]);

        Student::create([
            'name' => 'Hamza',
            'email' => 'hamza@gmail.com',
            'age' => 23,
            'course' => 'JavaScript',
        ]);

        Student::create([
            'name' => 'Bilal',
            'email' => 'bilal@gmail.com',
            'age' => 24,
            'course' => 'Python',
        ]);
    }
}