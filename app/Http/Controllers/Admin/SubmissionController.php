<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index()
    {
        $submissions = Submission::with(['user', 'practiceProblem.course'])
            ->latest()
            ->paginate(20);

        return view('admin.submissions.index', compact('submissions'));
    }

    public function show(Submission $submission)
    {
        $submission->load(['user', 'practiceProblem.course']);

        return view('admin.submissions.show', compact('submission'));
    }

    public function review(Request $request, Submission $submission)
    {
        $validated = $request->validate([
            'score' => 'required|integer|min:0',
            'feedback' => 'nullable|string',
        ]);

        $submission->update(array_merge($validated, [
            'status' => 'reviewed',
        ]));

        return back()->with('success', 'Submission reviewed successfully!');
    }
}
