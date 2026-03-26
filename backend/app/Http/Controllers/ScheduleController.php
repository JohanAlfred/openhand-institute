<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with('batch');

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $schedules = $query->orderBy('date')->orderBy('start_time')->get();

        return response()->json([
            'success' => true,
            'data' => $schedules
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'topic' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Check for scheduling conflicts
        $conflict = Schedule::where('batch_id', $validated['batch_id'])
            ->where('date', $validated['date'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                          ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule conflicts with an existing class'
            ], 422);
        }

        $schedule = Schedule::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Schedule created successfully',
            'data' => $schedule->load('batch')
        ], 201);
    }

    public function show(Schedule $schedule)
    {
        return response()->json([
            'success' => true,
            'data' => $schedule->load('batch')
        ]);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'batch_id' => 'sometimes|exists:batches,id',
            'date' => 'sometimes|date',
            'start_time' => 'sometimes',
            'end_time' => 'sometimes|after:start_time',
            'topic' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:scheduled,completed,cancelled',
        ]);

        $schedule->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Schedule updated successfully',
            'data' => $schedule->load('batch')
        ]);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Schedule deleted successfully'
        ]);
    }

    public function calendar(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'batch_id' => 'nullable|exists:batches,id',
        ]);

        $startDate = date('Y-m-d', strtotime("{$request->year}-{$request->month}-01"));
        $endDate = date('Y-m-t', strtotime($startDate));

        $query = Schedule::with(['batch.subject', 'batch.teacher'])
            ->whereBetween('date', [$startDate, $endDate]);

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        // Get schedules grouped by date
        $schedules = $query->orderBy('date')->orderBy('start_time')->get()
            ->groupBy('date');

        return response()->json([
            'success' => true,
            'data' => $schedules
        ]);
    }

    public function today()
    {
        $today = now()->toDateString();

        $schedules = Schedule::with(['batch.subject', 'batch.teacher'])
            ->whereDate('date', $today)
            ->where('status', 'scheduled')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $schedules
        ]);
    }
}