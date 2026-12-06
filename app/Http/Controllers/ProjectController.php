<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectStoreRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function store(ProjectStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Project::create($validated);

        return redirect()->back()->with('success', 'Project created successfully.');
    }
}
