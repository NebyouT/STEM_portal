<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\PracticeProblem;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::withCount(['lessons', 'practiceProblems', 'enrollments'])->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'track' => 'required|in:web_basics,python,scratch,robotics,general',
            'published' => 'boolean',
        ]);

        Course::create(array_merge($validated, [
            'created_by' => auth()->id(),
            'published' => $request->boolean('published'),
        ]));

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        $course->load(['lessons' => fn($q) => $q->orderBy('sort_order'), 'practiceProblems']);

        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'track' => 'required|in:web_basics,python,scratch,robotics,general',
            'published' => 'boolean',
        ]);

        $course->update(array_merge($validated, [
            'published' => $request->boolean('published'),
        ]));

        return redirect()->route('admin.courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // --- Lessons ---
    public function storeLesson(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer|min:0',
        ]);

        $maxSort = $course->lessons()->max('sort_order') ?? 0;

        Lesson::create(array_merge($validated, [
            'course_id' => $course->id,
            'sort_order' => $maxSort + 1,
        ]));

        return back()->with('success', 'Lesson added successfully!');
    }

    public function destroyLesson(Course $course, Lesson $lesson)
    {
        $lesson->delete();

        return back()->with('success', 'Lesson deleted.');
    }

    // --- Practice Problems ---
    public function storePractice(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'expected_output' => 'nullable|string',
            'hints' => 'nullable|string',
            'difficulty' => 'required|integer|between:1,5',
            'max_score' => 'required|integer|min:1',
            'deadline' => 'nullable|date',
        ]);

        PracticeProblem::create(array_merge($validated, [
            'course_id' => $course->id,
        ]));

        return back()->with('success', 'Practice problem added!');
    }

    public function destroyPractice(Course $course, PracticeProblem $problem)
    {
        $problem->delete();

        return back()->with('success', 'Practice problem deleted.');
    }
}
