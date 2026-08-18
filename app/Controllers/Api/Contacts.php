<?php

namespace App\Controllers\Api;

use App\Models\ContactModel;

class Contacts extends BaseApiController
{
    public function index()
    {
        $model = model(ContactModel::class);
        $rows  = $model->orderBy('id', 'DESC')->findAll();

        return $this->ok(array_map([$model, 'toApi'], $rows));
    }

    public function show($id = null)
    {
        $model = model(ContactModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Contact not found');
        }

        return $this->ok($model->toApi($row));
    }

    public function create()
    {
        $model = model(ContactModel::class);
        $data  = $model->fromApi($this->getJsonInput());
        if (empty($data['status'])) {
            $data['status'] = 'Unread';
        }

        $rules = [
            'name'    => 'required|min_length[2]',
            'email'   => 'required|valid_email',
            'phone'   => 'required|min_length[10]',
            'subject' => 'required',
            'message' => 'required',
        ];
        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $model->insert($data);
        if (! $id) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->respond([
            'message' => 'Contact message submitted successfully',
            'data'    => $model->toApi($model->find($id)),
        ], 201);
    }

    public function update($id = null)
    {
        $model = model(ContactModel::class);
        if (! $model->find($id)) {
            return $this->failNotFoundMessage('Contact not found');
        }
        $data = $model->fromApi($this->getJsonInput());
        $model->update($id, $data);

        return $this->ok($model->toApi($model->find($id)));
    }

    public function delete($id = null)
    {
        $model = model(ContactModel::class);
        $row   = $model->find($id);
        if (! $row) {
            return $this->failNotFoundMessage('Contact not found');
        }
        $model->delete($id);

        return $this->ok($model->toApi($row));
    }
}
