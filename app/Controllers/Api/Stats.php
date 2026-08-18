<?php

namespace App\Controllers\Api;

use App\Models\StatModel;

class Stats extends BaseApiController
{
    public function index()
    {
        $model = model(StatModel::class);
        $rows  = $model->orderBy('id', 'ASC')->findAll();

        return $this->ok(array_map([$model, 'toApi'], $rows));
    }

    public function show($id = null)
    {
        $model = model(StatModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Stats not found');
        }

        return $this->ok($model->toApi($row));
    }

    public function update($id = null)
    {
        $model = model(StatModel::class);
        if (! $model->find($id)) {
            return $this->failNotFoundMessage('Stats not found');
        }
        $data = $model->fromApi($this->getJsonInput());
        $model->update($id, $data);

        return $this->ok($model->toApi($model->find($id)));
    }
}
