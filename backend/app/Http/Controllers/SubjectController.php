<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::query();

        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        $subjects = $query->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $subjects
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects',
            'level' => 'required|in:AL,OL',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $subject = Subject::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Subject created successfully',
            'data' => $subject
        ], 201);
    }

    public function show(Subject $subject)
    {
        return response()->json([
            'success' => true,
            'data' => $subject->load('batches')
        ]);
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => ['sometimes', 'string', 'max:20', Rule::unique('subjects')->ignore($subject->id)],
            'level' => 'sometimes|in:AL,OL',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $subject->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Subject updated successfully',
            'data' => $subject
        ]);
    }

    public function destroy(Subject $subject)
    {
        if ($subject->batches()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete subject with associated batches'
            ], 422);
        }

        $subject->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subject deleted successfully'
        ]);
    }
}