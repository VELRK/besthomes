<?php

namespace App\Controllers\Api;

use App\Models\TestimonialModel;

class Testimonials extends BaseApiController
{
    public function index()
    {
        $model = model(TestimonialModel::class);
        $rows  = $model->orderBy('id', 'DESC')->findAll();

        return $this->ok(array_map([$model, 'toApi'], $rows));
    }

    public function show($id = null)
    {
        $model = model(TestimonialModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Testimonial not found');
        }

        return $this->ok($model->toApi($row));
    }

    public function create()
    {
        $model = model(TestimonialModel::class);
        $data  = $model->fromApi($this->getJsonInput());
        $id    = $model->insert($data);
        if (! $id) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->created($model->toApi($model->find($id)));
    }

    public function update($id = null)
    {
        $model = model(TestimonialModel::class);
        if (! $model->find($id)) {
            return $this->failNotFoundMessage('Testimonial not found');
        }
        $data = $model->fromApi($this->getJsonInput());
        $model->update($id, $data);

        return $this->ok($model->toApi($model->find($id)));
    }

    public function delete($id = null)
    {
        $model = model(TestimonialModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Testimonial not found');
        }
        $model->delete($id);

        return $this->ok($model->toApi($row));
    }
}
