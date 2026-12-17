<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\WorkoutSchedule;
use Illuminate\Http\Request;

class WorkoutScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return WorkoutSchedule::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status_nikah' => 'required|in:menikah,belum menikah',
            'kondisi' => 'required|in:baik,sangat baik',
        ]);
        return WorkoutSchedule::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return WorkoutSchedule::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $schedule = WorkoutSchedule::findOrFail($id);
        $validated = $request->validate([
            'day' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'status_nikah' => 'sometimes|required|in:menikah,belum menikah',
            'kondisi' => 'sometimes|required|in:baik,sangat baik',
        ]);
        $schedule->update($validated);
        return $schedule;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = WorkoutSchedule::findOrFail($id);
        $schedule->delete();
        return response()->noContent();
    }
}
