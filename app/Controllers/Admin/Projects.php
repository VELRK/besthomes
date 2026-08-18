<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageUploader;
use App\Models\ProjectModel;

class Projects extends BaseController
{
    public function index()
    {
        return view('admin/projects/index', [
            'title'    => 'Projects',
            'projects' => model(ProjectModel::class)->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/projects/form', [
            'title'   => 'Add Project',
            'project' => null,
            'action'  => site_url('admin/projects/store'),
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
            return redirect()->back()->withInput()->with('error', 'Thumbnail image is required.');
        }

        model(ProjectModel::class)->insert($data);

        return redirect()->to('/admin/projects')->with('success', 'Project created.');
    }

    public function edit($id)
    {
        $project = model(ProjectModel::class)->find($id);
        if (! $project) {
            return redirect()->to('/admin/projects')->with('error', 'Project not found.');
        }

        return view('admin/projects/form', [
            'title'   => 'Edit Project',
            'project' => $project,
            'action'  => site_url('admin/projects/update/' . $id),
        ]);
    }

    public function update($id)
    {
        $model = model(ProjectModel::class);
        if (! $model->find($id)) {
            return redirect()->to('/admin/projects')->with('error', 'Project not found.');
        }

        try {
            $data = $this->collect();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        if (empty($data['image'])) {
            return redirect()->back()->withInput()->with('error', 'Thumbnail image is required.');
        }

        $model->update($id, $data);

        return redirect()->to('/admin/projects')->with('success', 'Project updated.');
    }

    public function delete($id)
    {
        model(ProjectModel::class)->delete($id);

        return redirect()->to('/admin/projects')->with('success', 'Project deleted.');
    }

    private function collect(): array
    {
        $uploader = new ImageUploader();
        $features = array_values(array_filter(array_map('trim', explode("\n", (string) $this->request->getPost('features')))));

        $image = trim((string) $this->request->getPost('image'));
        $uploadedThumb = $uploader->upload($this->request->getFile('image_file'), 'projects');
        if ($uploadedThumb) {
            $image = $uploadedThumb;
        }

        $keep = $this->request->getPost('images_keep');
        $gallery = is_array($keep) ? array_values(array_filter(array_map('trim', $keep))) : [];
        $newGallery = $uploader->uploadMany($this->request->getFileMultiple('images_files') ?: [], 'projects');
        $gallery = array_values(array_unique(array_merge($gallery, $newGallery)));

        return array_merge([
            'title'          => $this->request->getPost('title'),
            'location'       => $this->request->getPost('location'),
            'total_plots'    => $this->request->getPost('total_plots'),
            'property_type'  => $this->request->getPost('property_type'),
            'available_size' => $this->request->getPost('available_size'),
            'price'          => $this->request->getPost('price'),
            'features'       => json_encode($features),
            'possession'     => $this->request->getPost('possession'),
            'configuration'  => $this->request->getPost('configuration'),
            'description'    => $this->request->getPost('description'),
            'image'          => $image,
            'images'         => json_encode($gallery),
            'status'         => $this->request->getPost('status') ?: 'ongoing',
            'youtube_id'     => $this->request->getPost('youtube_id'),
            'map_embed_url'  => $this->request->getPost('map_embed_url'),
        ], \App\Models\ProjectModel::seoFromRequest($this->request));
    }
}
