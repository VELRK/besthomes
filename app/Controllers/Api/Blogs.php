<?php

namespace App\Controllers\Api;

use App\Models\BlogModel;

class Blogs extends BaseApiController
{
    public function index()
    {
        $model = model(BlogModel::class);
        $rows  = $model->orderBy('id', 'DESC')->findAll();

        return $this->ok(array_map([$model, 'toApi'], $rows));
    }

    public function show($id = null)
    {
        $model = model(BlogModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Blog not found');
        }

        return $this->ok($model->toApi($row));
    }

    public function create()
    {
        $model = model(BlogModel::class);
        $data  = $model->fromApi($this->getJsonInput());
        $id    = $model->insert($data);
        if (! $id) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->created($model->toApi($model->find($id)));
    }

    public function update($id = null)
    {
        $model = model(BlogModel::class);
        if (! $model->find($id)) {
            return $this->failNotFoundMessage('Blog not found');
        }
        $data = $model->fromApi($this->getJsonInput());
        $model->update($id, $data);

        return $this->ok($model->toApi($model->find($id)));
    }

    public function delete($id = null)
    {
        $model = model(BlogModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Blog not found');
        }
        $model->delete($id);

        return $this->ok($model->toApi($row));
    }
}
