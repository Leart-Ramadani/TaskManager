<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskFilterRequest;
use App\Http\Requests\TaskRequest;
use App\Http\Requests\TaskStatusRequest;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;

class TaskController extends Controller
{
    public function __construct(public TaskService $taskService) {}

    public function store(TaskRequest $request)
    {
        $this->taskService->store($request->validated());

        return redirect()->back();
    }

    public function edit($taskId)
    {
        $task = Task::findOrFail($taskId);
        return view('tasks.edit', compact('task'));
    }

    public function update(TaskRequest $request, $taskId)
    {
        $this->taskService->update($taskId, $request->validated());

        return redirect()->back();
    }

    public function destroy($taskId)
    {
        $task = Task::findOrFail($taskId);
        $task->delete();

        return redirect()->back();
    }

    public function updateStatus(TaskStatusRequest $request, $taskId)
    {
        $task = $this->taskService->updateStatus($taskId, $request->validated()['status']);

        return response()->json([
            'success' => true,
            'task' => [
                'id' => $task->id,
                'title' => $task->title,
                'status' => $task->status,
                'position' => $task->position,
            ],
            'project' => [
                'id' => $task->project->id,
                'status' => $task->project->status,
            ],
        ]);
    }

    public function listByProject(TaskFilterRequest $request, $projectId)
    {
        Project::findOrFail($projectId);

        $tasks = $this->taskService->listByProject($projectId, $request->validated());

        return response()->json([
            'success' => true,
            'tasks' => $tasks->map(fn($t) => [
                'id' => $t->id,
                'title' => $t->title,
                'status' => $t->status,
                'position' => $t->position,
            ])->values(),
        ]);
    }
}
