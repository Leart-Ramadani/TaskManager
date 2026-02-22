<?php

namespace App\Services;

use App\Models\Project;

class ProjectService
{
    public function __construct(public Project $projectModel) {}

    public function store($data)
    {
        $model = $this->projectModel;

        $model->title = $data['title'];
        $model->project_type_id = $data['project_type_id'];
        $model->status = $data['status'] ?? 'draft';
        $model->save();

        return $model->fresh(['projectType']);
    }

    public function update($projectId, $data)
    {
        $model = $this->projectModel->findOrFail($projectId);

        $model->title = $data['title'];
        $model->project_type_id = $data['project_type_id'];
        $model->status = $data['status'] ?? $model->status;
        $model->save();

        return $model->fresh(['projectType']);
    }
}
