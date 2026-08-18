<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageUploader;
use App\Models\GalleryModel;

class Gallery extends BaseController
{
    public function index()
    {
        return view('admin/gallery/index', [
            'title'   => 'Gallery',
            'gallery' => model(GalleryModel::class)->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/gallery/form', [
            'title'  => 'Add Gallery Item',
            'item'   => null,
            'action' => site_url('admin/gallery/store'),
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
        model(GalleryModel::class)->insert($data);

        return redirect()->to('/admin/gallery')->with('success', 'Gallery item created.');
    }

    public function edit($id)
    {
        $item = model(GalleryModel::class)->find($id);
        if (! $item) {
            return redirect()->to('/admin/gallery')->with('error', 'Not found.');
        }

        return view('admin/gallery/form', [
            'title'  => 'Edit Gallery Item',
            'item'   => $item,
            'action' => site_url('admin/gallery/update/' . $id),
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
        model(GalleryModel::class)->update($id, $data);

        return redirect()->to('/admin/gallery')->with('success', 'Gallery item updated.');
    }

    public function delete($id)
    {
        model(GalleryModel::class)->delete($id);

        return redirect()->to('/admin/gallery')->with('success', 'Gallery item deleted.');
    }

    private function collect(): array
    {
        $uploader = new ImageUploader();
        $image    = trim((string) $this->request->getPost('image'));
        $uploaded = $uploader->upload($this->request->getFile('image_file'), 'gallery');
        if ($uploaded) {
            $image = $uploaded;
        }

        return [
            'title' => $this->request->getPost('title'),
            'image' => $image,
        ];
    }
}
