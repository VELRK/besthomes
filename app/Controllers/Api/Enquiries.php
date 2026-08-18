<?php

namespace App\Controllers\Api;

use App\Models\EnquiryModel;

class Enquiries extends BaseApiController
{
    public function index()
    {
        $model = model(EnquiryModel::class);
        $rows  = $model->orderBy('id', 'DESC')->findAll();

        return $this->ok(array_map([$model, 'toApi'], $rows));
    }

    public function show($id = null)
    {
        $model = model(EnquiryModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Enquiry not found');
        }

        return $this->ok($model->toApi($row));
    }

    public function create()
    {
        $model = model(EnquiryModel::class);
        $input = $this->getJsonInput();
        $data  = $model->fromApi($input);
        if (empty($data['status'])) {
            $data['status'] = 'New';
        }

        $rules = [
            'name'    => 'required|min_length[2]',
            'email'   => 'required|valid_email',
            'phone'   => 'required|min_length[10]',
            'purpose' => 'required',
        ];
        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $model->insert($data);
        if (! $id) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->respond([
            'message' => 'Enquiry submitted successfully',
            'data'    => $model->toApi($model->find($id)),
        ], 201);
    }

    public function update($id = null)
    {
        $model = model(EnquiryModel::class);
        if (! $model->find($id)) {
            return $this->failNotFoundMessage('Enquiry not found');
        }
        $data = $model->fromApi($this->getJsonInput());
        $model->update($id, $data);

        return $this->ok($model->toApi($model->find($id)));
    }

    public function delete($id = null)
    {
        $model = model(EnquiryModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Enquiry not found');
        }
        $model->delete($id);

        return $this->ok($model->toApi($row));
    }
}
