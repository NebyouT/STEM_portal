<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cohort;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CohortController extends Controller
{
    public function index()
    {
        $cohorts = Cohort::withCount(['applications', 'enrollments'])
            ->orderByDesc('year')
            ->get();

        return view('admin.cohorts.index', compact('cohorts'));
    }

    public function create()
    {
        return view('admin.cohorts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:2020|max:2030',
            'status' => 'required|in:upcoming,active,completed,archived',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'application_deadline' => 'nullable|date',
            'max_students' => 'required|integer|min:1|max:500',
            'description' => 'nullable|string',
        ]);

        Cohort::create($validated);

        return redirect()->route('admin.cohorts.index')
            ->with('success', 'Cohort created successfully!');
    }

    public function show(Cohort $cohort)
    {
        $cohort->loadCount(['applications', 'enrollments']);

        $enrollments = Enrollment::where('cohort_id', $cohort->id)
            ->with(['user', 'course'])
            ->get();

        $students = $enrollments->pluck('user')->unique('id');

        $courseProgress = $enrollments->groupBy('course_id')->map(function ($group) {
            return [
                'course' => $group->first()->course,
                'avg_progress' => round($group->avg('progress')),
                'enrolled' => $group->count(),
            ];
        });

        return view('admin.cohorts.show', compact('cohort', 'enrollments', 'students', 'courseProgress'));
    }

    public function edit(Cohort $cohort)
    {
        return view('admin.cohorts.edit', compact('cohort'));
    }

    public function update(Request $request, Cohort $cohort)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:2020|max:2030',
            'status' => 'required|in:upcoming,active,completed,archived',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'application_deadline' => 'nullable|date',
            'max_students' => 'required|integer|min:1|max:500',
            'description' => 'nullable|string',
        ]);

        $cohort->update($validated);

        return redirect()->route('admin.cohorts.show', $cohort)
            ->with('success', 'Cohort updated successfully!');
    }
}
