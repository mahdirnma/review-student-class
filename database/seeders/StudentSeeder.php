<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::create([
            'firstName' => 'ali',
            'lastName' => 'azizi',
            'gender' => 'male',
            'age' => 25,
        ]);
        Student::create([
            'firstName' => 'zahra',
            'lastName' => 'zahedi',
            'gender' => 'female',
            'age' => 20,
        ]);

    }
}
