<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageUploader;
use App\Models\AmenityModel;

class Amenities extends BaseController
{
    public function index()
    {
        return view('admin/amenities/index', [
            'title'     => 'Amenities',
            'amenities' => model(AmenityModel::class)->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/amenities/form', [
            'title'   => 'Add Amenity',
            'amenity' => null,
            'action'  => site_url('admin/amenities/store'),
        ]);
    }

    public function store()
    {
        try {
            $data = $this->collect();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        if (empty($data['image'])) {
            return redirect()->back()->withInput()->with('error', 'Image is required.');
        }
        model(AmenityModel::class)->insert($data);

        return redirect()->to('/admin/amenities')->with('success', 'Amenity created.');
    }

    public function edit($id)
    {
        $amenity = model(AmenityModel::class)->find($id);
        if (! $amenity) {
            return redirect()->to('/admin/amenities')->with('error', 'Not found.');
        }

        return view('admin/amenities/form', [
            'title'   => 'Edit Amenity',
            'amenity' => $amenity,
            'action'  => site_url('admin/amenities/update/' . $id),
        ]);
    }

    public function update($id)
    {
        try {
            $data = $this->collect();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        if (empty($data['image'])) {
            return redirect()->back()->withInput()->with('error', 'Image is required.');
        }
        model(AmenityModel::class)->update($id, $data);

        return redirect()->to('/admin/amenities')->with('success', 'Amenity updated.');
    }

    public function delete($id)
    {
        model(AmenityModel::class)->delete($id);

        return redirect()->to('/admin/amenities')->with('success', 'Amenity deleted.');
    }

    private function collect(): array
    {
        $uploader = new ImageUploader();
        $image    = trim((string) $this->request->getPost('image'));
        $uploaded = $uploader->upload($this->request->getFile('image_file'), 'amenities');
        if ($uploaded) {
            $image = $uploaded;
        }

        $size = (string) $this->request->getPost('size');
        if (! in_array($size, ['small', 'large'], true)) {
            $size = 'small';
        }

        return [
            'title' => $this->request->getPost('title'),
            'image' => $image,
            'size'  => $size,
        ];
    }
}
