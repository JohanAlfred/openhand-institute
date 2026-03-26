<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BatchController extends Controller
{
    public function index(Request $request)
    {
        $query = Batch::with(['subject', 'teacher', 'enrollments']);

        if ($request->has('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        if ($request->has('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        $batches = $query->orderBy('created_at', 'desc')->get();

        // Add student count to each batch
        $batches->each(function ($batch) {
            $batch->student_count = $batch->enrollments()->where('status', 'active')->count();
        });

        return response()->json([
            'success' => true,
            'data' => $batches
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'level' => 'required|in:AL,OL',
            'teacher_id' => 'required|exists:users,id',
            'academic_year' => 'required|string|max:10',
            'max_students' => 'nullable|integer|min:1|max:100',
            'description' => 'nullable|string',
        ]);

        // Verify teacher has teacher role
        $teacher = User::findOrFail($request->teacher_id);
        if ($teacher->role !== 'teacher') {
            return response()->json([
                'success' => false,
                'message' => 'Selected user is not a teacher'
            ], 422);
        }

        $batch = Batch::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Batch created successfully',
            'data' => $batch->load(['subject', 'teacher'])
        ], 201);
    }

    public function show(Batch $batch)
    {
        return response()->json([
            'success' => true,
            'data' => $batch->load(['subject', 'teacher', 'schedules', 'enrollments.student'])
        ]);
    }

    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'subject_id' => 'sometimes|exists:subjects,id',
            'level' => 'sometimes|in:AL,OL',
            'teacher_id' => 'sometimes|exists:users,id',
            'academic_year' => 'sometimes|string|max:10',
            'status' => 'sometimes|in:active,inactive,completed',
            'max_students' => 'nullable|integer|min:1|max:100',
            'description' => 'nullable|string',
        ]);

        if (isset($validated['teacher_id'])) {
            $teacher = User::findOrFail($validated['teacher_id']);
            if ($teacher->role !== 'teacher') {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected user is not a teacher'
                ], 422);
            }
        }

        $batch->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Batch updated successfully',
            'data' => $batch->load(['subject', 'teacher'])
        ]);
    }

    public function destroy(Batch $batch)
    {
        if ($batch->enrollments()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete batch with enrolled students'
            ], 422);
        }

        $batch->delete();

        return response()->json([
            'success' => true,
            'message' => 'Batch deleted successfully'
        ]);
    }

    public function students(Batch $batch)
    {
        $students = $batch->enrollments()
            ->with('student')
            ->where('status', 'active')
            ->get()
            ->map(function ($enrollment) {
                return [
                    'enrollment_id' => $enrollment->id,
                    'student' => $enrollment->student,
                    'admission_fee' => $enrollment->admission_fee,
                    'monthly_fee' => $enrollment->monthly_fee,
                    'enrolled_at' => $enrollment->enrolled_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

    public function addStudent(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
            'admission_fee' => 'nullable|numeric|min:0',
            'monthly_fee' => 'nullable|numeric|min:0',
            'enrolled_at' => 'required|date',
        ]);

        // Verify student role
        $student = User::findOrFail($validated['student_id']);
        if ($student->role !== 'student') {
            return response()->json([
                'success' => false,
                'message' => 'Selected user is not a student'
            ], 422);
        }

        // Check if already enrolled
        if ($batch->enrollments()->where('student_id', $validated['student_id'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Student is already enrolled in this batch'
            ], 422);
        }

        // Check max students
        if ($batch->enrollments()->where('status', 'active')->count() >= $batch->max_students) {
            return response()->json([
                'success' => false,
                'message' => 'Batch is full'
            ], 422);
        }

        $enrollment = $batch->enrollments()->create([
            'student_id' => $validated['student_id'],
            'admission_fee' => $validated['admission_fee'] ?? 0,
            'monthly_fee' => $validated['monthly_fee'] ?? 0,
            'enrolled_at' => $validated['enrolled_at'],
            'status' => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Student added to batch successfully',
            'data' => $enrollment
        ], 201);
    }

    public function removeStudent(Batch $batch, $studentId)
    {
        $enrollment = $batch->enrollments()->where('student_id', $studentId)->first();

        if (!$enrollment) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found in this batch'
            ], 404);
        }

        $enrollment->update(['status' => 'inactive']);

        return response()->json([
            'success' => true,
            'message' => 'Student removed from batch successfully'
        ]);
    }
}