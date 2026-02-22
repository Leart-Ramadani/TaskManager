<?php

namespace App\Services;

use App\Models\ProjectType;

class ProjectTypeService
{
    public function __construct(public ProjectType $projectTypeModel) {}

    public function store($data)
    {
        $model = $this->projectTypeModel;
        $model->name = $data['name'];
        $model->save();

        return $model->fresh();
    }

    public function update($typeId, $data)
    {
        $model = $this->projectTypeModel->findOrFail($typeId);
        $model->name = $data['name'];
        $model->save();

        return $model->fresh();
    }
}
