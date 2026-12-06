<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $students = collect([
        //     [
        //         'name' => 'Rafeek',
        //         'email' => 'rafeek@gmail.com'
        //     ],
        //     [
        //         'name' => 'Safeek',
        //         'email' => 'safeek@gmail.com'
        //     ],
        //     [
        //         'name' => 'Alfahad',
        //         'email' => 'alfahad@gmail.com'
        //     ],
        // ]);

        // Student::create([
        //     'name' => 'Nadim Ahmad',
        //     'email' => 'nadimahmad630@gmail.com',
        // ]);

        // $json = File::get(path: 'database/json/students.js');
        // $students = collect(json_decode($json));
        
        // $students->each(function($student) {
        //     Student::create([
        //         'name' => $student->name,
        //         'email' => $student->email
        //     ]);
        // });

        for($i=1; $i<=10; $i++) {
            Student::create([
                'name' => fake()->name(),
                'email' => fake()->unique()->email()
            ]);
        }
    }
}
