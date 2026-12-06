<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;

class HomeController extends Controller
{
    public function index() : \Illuminate\View\View
    {
        $projects = Project::get(['id', 'name', 'description']);

        $tasks = Task::with('project')
            ->when(request('project_id'), function ($query, $projectId) {
                $query->where('project_id', $projectId);
            })
            ->orderBy('priority', 'asc')
            ->get(['id', 'project_id', 'title', 'priority', 'created_at']);

        return view('welcome', compact('projects', 'tasks'));
    }
}
