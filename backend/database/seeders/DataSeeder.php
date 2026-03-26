<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Subject;
use App\Models\Batch;
use App\Models\Schedule;

class DataSeeder extends Seeder
{
    public function run(): void
    {
        // Create subjects
        $subjects = [
            // A/L Subjects
            ['name' => 'Physics', 'code' => 'PHY-AL', 'level' => 'AL', 'description' => 'Advanced Level Physics'],
            ['name' => 'Chemistry', 'code' => 'CHEM-AL', 'level' => 'AL', 'description' => 'Advanced Level Chemistry'],
            ['name' => 'Biology', 'code' => 'BIO-AL', 'level' => 'AL', 'description' => 'Advanced Level Biology'],
            ['name' => 'Mathematics', 'code' => 'MATH-AL', 'level' => 'AL', 'description' => 'Advanced Level Mathematics'],
            ['name' => 'Combined Mathematics', 'code' => 'CM-AL', 'level' => 'AL', 'description' => 'Combined Mathematics'],
            ['name' => 'Economics', 'code' => 'ECO-AL', 'level' => 'AL', 'description' => 'Advanced Level Economics'],
            ['name' => 'Business Studies', 'code' => 'BS-AL', 'level' => 'AL', 'description' => 'Advanced Level Business Studies'],
            ['name' => 'Accounting', 'code' => 'ACC-AL', 'level' => 'AL', 'description' => 'Advanced Level Accounting'],
            // O/L Subjects
            ['name' => 'Mathematics', 'code' => 'MATH-OL', 'level' => 'OL', 'description' => 'Ordinary Level Mathematics'],
            ['name' => 'Science', 'code' => 'SCI-OL', 'level' => 'OL', 'description' => 'Ordinary Level Science'],
            ['name' => 'English', 'code' => 'ENG-OL', 'level' => 'OL', 'description' => 'Ordinary Level English'],
            ['name' => 'History', 'code' => 'HIST-OL', 'level' => 'OL', 'description' => 'Ordinary Level History'],
            ['name' => 'ICT', 'code' => 'ICT-OL', 'level' => 'OL', 'description' => 'Ordinary Level ICT'],
            ['name' => 'Sinhala', 'code' => 'SIN-OL', 'level' => 'OL', 'description' => 'Ordinary Level Sinhala'],
            ['name' => 'Tamil', 'code' => 'TAM-OL', 'level' => 'OL', 'description' => 'Ordinary Level Tamil'],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }

        // Get teacher user
        $teacher = User::where('role', 'teacher')->first();

        if ($teacher) {
            $physicsSubject = Subject::where('code', 'PHY-AL')->first();
            $mathSubject = Subject::where('code', 'MATH-OL')->first();

            if ($physicsSubject) {
                Batch::create([
                    'name' => 'AL Physics 2024 - Batch A',
                    'subject_id' => $physicsSubject->id,
                    'level' => 'AL',
                    'teacher_id' => $teacher->id,
                    'academic_year' => '2024',
                    'status' => 'active',
                    'max_students' => 30,
                    'description' => 'Advanced Level Physics morning batch',
                ]);
            }

            if ($mathSubject) {
                Batch::create([
                    'name' => 'OL Mathematics 2024 - Batch A',
                    'subject_id' => $mathSubject->id,
                    'level' => 'OL',
                    'teacher_id' => $teacher->id,
                    'academic_year' => '2024',
                    'status' => 'active',
                    'max_students' => 25,
                    'description' => 'Ordinary Level Mathematics evening batch',
                ]);
            }
        }

        // Create sample schedules
        $batch = Batch::first();
        if ($batch) {
            $today = now();
            
            // Today's schedule
            Schedule::create([
                'batch_id' => $batch->id,
                'date' => $today,
                'start_time' => '08:30:00',
                'end_time' => '10:00:00',
                'topic' => 'Introduction to Kinematics',
                'description' => 'Basic concepts of motion and kinematics',
                'status' => 'scheduled',
            ]);

            // Tomorrow's schedule
            Schedule::create([
                'batch_id' => $batch->id,
                'date' => $today->copy()->addDay(),
                'start_time' => '08:30:00',
                'end_time' => '10:00:00',
                'topic' => 'Newton\'s Laws of Motion',
                'description' => 'Understanding Newton\'s three laws',
                'status' => 'scheduled',
            ]);
        }
    }
}