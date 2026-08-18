<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageUploader;
use App\Models\TestimonialModel;

class Testimonials extends BaseController
{
    public function index()
    {
        return view('admin/testimonials/index', [
            'title'        => 'Testimonials',
            'testimonials' => model(TestimonialModel::class)->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/testimonials/form', [
            'title'       => 'Add Testimonial',
            'testimonial' => null,
            'action'      => site_url('admin/testimonials/store'),
        ]);
    }

    public function store()
    {
        try {
            $data = $this->collect();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        model(TestimonialModel::class)->insert($data);

        return redirect()->to('/admin/testimonials')->with('success', 'Testimonial created.');
    }

    public function edit($id)
    {
        $row = model(TestimonialModel::class)->find($id);
        if (! $row) {
            return redirect()->to('/admin/testimonials')->with('error', 'Not found.');
        }

        return view('admin/testimonials/form', [
            'title'       => 'Edit Testimonial',
            'testimonial' => $row,
            'action'      => site_url('admin/testimonials/update/' . $id),
        ]);
    }

    public function update($id)
    {
        try {
            $data = $this->collect();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        model(TestimonialModel::class)->update($id, $data);

        return redirect()->to('/admin/testimonials')->with('success', 'Testimonial updated.');
    }

    public function delete($id)
    {
        model(TestimonialModel::class)->delete($id);

        return redirect()->to('/admin/testimonials')->with('success', 'Testimonial deleted.');
    }

    private function collect(): array
    {
        $uploader = new ImageUploader();
        $avatar   = trim((string) $this->request->getPost('avatar'));
        $uploaded = $uploader->upload($this->request->getFile('avatar_file'), 'testimonials');
        if ($uploaded) {
            $avatar = $uploaded;
        }

        return [
            'name'      => $this->request->getPost('name'),
            'role'      => $this->request->getPost('role'),
            'location'  => $this->request->getPost('location'),
            'rating'    => (int) $this->request->getPost('rating'),
            'comment'   => $this->request->getPost('comment'),
            'avatar'    => $avatar !== '' ? $avatar : null,
            'video_url' => $this->request->getPost('video_url'),
        ];
    }
}
