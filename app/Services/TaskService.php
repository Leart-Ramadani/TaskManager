<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;

class TaskService
{
    public function __construct(public Task $taskModel) {}

    public function store($data)
    {
        $maxPosition = $this->taskModel
            ->where('project_id', $data['project_id'])
            ->max('position');

        $task = $this->taskModel->create([
            'title' => $data['title'],
            'project_id' => $data['project_id'],
            'status' => $data['status'] ?? 'backlog',
            'position' => $data['position'] ?? (($maxPosition ?? -1) + 1),
        ]);

        $this->syncProjectStatus($data['project_id']);

        return $task->fresh();
    }

    public function update($taskId, $data)
    {
        $task = $this->taskModel->findOrFail($taskId);

        $task->update([
            'title' => $data['title'],
            'status' => $data['status'] ?? $task->status,
            'position' => $data['position'] ?? $task->position,
        ]);

        $this->syncProjectStatus($task->project_id);

        return $task->fresh();
    }


    public function updateStatus($taskId, $status)
    {
        $task = $this->taskModel->with('project')->findOrFail($taskId);
        $task->status = $status;
        $task->save();

        $this->syncProjectStatus($task->project_id);

        return $task->fresh(['project']);
    }

    public function syncProjectStatus($projectId)
    {
        $project = Project::findOrFail($projectId);

        $hasTasks = $project->tasks()->exists();
        $unfinishedCount = $project->tasks()->whereNotIn('status', ['completed'])->count();

        if (!$hasTasks) {
            $project->status = 'draft';
        } elseif ($unfinishedCount === 0) {
            $project->status = 'completed';
        } else {
            $project->status = 'active';
        }

        $project->save();
    }

    public function listByProject($projectId, $filters = [])
    {
        $query = $this->taskModel
            ->where('project_id', $projectId)
            ->orderBy('position');

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where('title', 'like', '%' . $search . '%');
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        return $query->get();
    }
}
