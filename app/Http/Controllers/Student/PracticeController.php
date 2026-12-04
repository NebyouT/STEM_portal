<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PracticeProblem;
use App\Models\Submission;
use Illuminate\Http\Request;

class PracticeController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $problems = PracticeProblem::whereHas('course.enrollments', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['course', 'submissions' => function ($q) use ($user) {
            $q->where('user_id', $user->id);
        }])->get();

        return view('student.practice.index', compact('problems'));
    }

    public function show(PracticeProblem $problem)
    {
        $user = auth()->user();

        $submissions = Submission::where('practice_problem_id', $problem->id)
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $problem->load('course');

        return view('student.practice.show', compact('problem', 'submissions'));
    }

    public function submit(Request $request, PracticeProblem $problem)
    {
        $validated = $request->validate([
            'answer' => 'required|string',
        ]);

        Submission::create([
            'practice_problem_id' => $problem->id,
            'user_id' => auth()->id(),
            'answer' => $validated['answer'],
        ]);

        return back()->with('success', 'Submission received! Your instructor will review it soon.');
    }
}
