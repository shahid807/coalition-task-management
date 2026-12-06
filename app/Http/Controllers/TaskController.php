<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskFormRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function store(TaskFormRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Task::create($validated);

        return redirect()->back()->with('success', 'Task created successfully.');
    }

    public function update(TaskFormRequest $request, Task $task): RedirectResponse
    {
        $validated = $request->validated();
        $task->update($validated);

        return redirect()->back()->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->back()->with('success', 'Task deleted successfully.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tasks' => ['required', 'array'],
            'tasks.*' => ['required', 'integer', 'distinct', 'exists:tasks,id'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['tasks'] as $index => $taskId) {
                Task::where('id', $taskId)->update([
                    'priority' => $index + 1,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Task priority updated successfully.',
        ]);
    }
}
