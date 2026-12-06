<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectStoreRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function create()
    {
        abort(404);
    }

    public function store(ProjectStoreRequest $request) : RedirectResponse
    {
        $validated = $request->validated();

        Project::create($validated);

        return redirect()->back()->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        abort(404);
    }

    public function edit(Project $project)
    {
        abort(404);
    }

    public function update(Request $request, Project $project)
    {
        abort(404);
    }

    public function destroy(Project $project)
    {
        abort(404);
    }
}
