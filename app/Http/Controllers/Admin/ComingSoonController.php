<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComingSoonProject;
use Illuminate\Http\Request;

class ComingSoonController extends Controller
{
    public function index()
    {
        $projects = ComingSoonProject::orderBy('sort_order')->get();
        return view('admin.coming-soon.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.coming-soon.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:project,course,program',
            'expected_date' => 'nullable|date',
            'image_url' => 'nullable|url',
            'accepting_registrations' => 'boolean',
            'visible' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        ComingSoonProject::create(array_merge($validated, [
            'accepting_registrations' => $request->boolean('accepting_registrations'),
            'visible' => $request->boolean('visible', true),
        ]));

        return redirect()->route('admin.coming-soon.index')
            ->with('success', 'Coming soon item created!');
    }

    public function show(ComingSoonProject $project)
    {
        $project->load('registrations');
        return view('admin.coming-soon.show', compact('project'));
    }

    public function edit(ComingSoonProject $project)
    {
        return view('admin.coming-soon.edit', compact('project'));
    }

    public function update(Request $request, ComingSoonProject $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:project,course,program',
            'expected_date' => 'nullable|date',
            'image_url' => 'nullable|url',
            'accepting_registrations' => 'boolean',
            'visible' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $project->update(array_merge($validated, [
            'accepting_registrations' => $request->boolean('accepting_registrations'),
            'visible' => $request->boolean('visible'),
        ]));

        return redirect()->route('admin.coming-soon.index')
            ->with('success', 'Updated successfully!');
    }

    public function destroy(ComingSoonProject $project)
    {
        $project->delete();
        return back()->with('success', 'Deleted.');
    }
}
