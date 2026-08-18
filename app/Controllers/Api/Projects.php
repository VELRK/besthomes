<?php

namespace App\Controllers\Api;

use App\Models\ProjectModel;

class Projects extends BaseApiController
{
    protected $modelName = ProjectModel::class;

    public function index()
    {
        /** @var ProjectModel $model */
        $model = model(ProjectModel::class);
        $rows  = $model->orderBy('id', 'ASC')->findAll();

        return $this->ok(array_map([$model, 'toApi'], $rows));
    }

    public function show($id = null)
    {
        /** @var ProjectModel $model */
        $model = model(ProjectModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Project not found');
        }

        return $this->ok($model->toApi($row));
    }

    public function create()
    {
        /** @var ProjectModel $model */
        $model = model(ProjectModel::class);
        $data  = $model->fromApi($this->getJsonInput());
        $id    = $model->insert($data);
        if (! $id) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->created($model->toApi($model->find($id)));
    }

    public function update($id = null)
    {
        /** @var ProjectModel $model */
        $model = model(ProjectModel::class);
        if (! $model->find($id)) {
            return $this->failNotFoundMessage('Project not found');
        }
        $data = $model->fromApi($this->getJsonInput());
        $model->update($id, $data);

        return $this->ok($model->toApi($model->find($id)));
    }

    public function delete($id = null)
    {
        /** @var ProjectModel $model */
        $model = model(ProjectModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Project not found');
        }
        $model->delete($id);

        return $this->ok($model->toApi($row));
    }
}
