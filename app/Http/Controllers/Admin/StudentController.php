<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'student');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('school_name', 'like', "%{$search}%");
            });
        }

        $students = $query->withCount('enrollments')->latest()->paginate(20);

        return view('admin.students.index', compact('students'));
    }

    public function show(User $student)
    {
        $student->load(['enrollments.course', 'enrollments.cohort', 'submissions.practiceProblem']);

        return view('admin.students.show', compact('student'));
    }
}
