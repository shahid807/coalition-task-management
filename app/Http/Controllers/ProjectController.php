<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectStoreRequest;
use App\Models\Project;
use Illuminate\Http\Request;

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

    public function store(ProjectStoreRequest $request)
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
