<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageUploader;
use App\Models\VideoModel;

class Videos extends BaseController
{
    public function index()
    {
        return view('admin/videos/index', [
            'title'  => 'Videos',
            'videos' => model(VideoModel::class)->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/videos/form', [
            'title'  => 'Add Video',
            'video'  => null,
            'action' => site_url('admin/videos/store'),
        ]);
    }

    public function store()
    {
        try {
            $data = $this->collect();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        if (empty($data['thumbnail'])) {
            return redirect()->back()->withInput()->with('error', 'Thumbnail image is required.');
        }
        model(VideoModel::class)->insert($data);

        return redirect()->to('/admin/videos')->with('success', 'Video created.');
    }

    public function edit($id)
    {
        $video = model(VideoModel::class)->find($id);
        if (! $video) {
            return redirect()->to('/admin/videos')->with('error', 'Not found.');
        }

        return view('admin/videos/form', [
            'title'  => 'Edit Video',
            'video'  => $video,
            'action' => site_url('admin/videos/update/' . $id),
        ]);
    }

    public function update($id)
    {
        try {
            $data = $this->collect();
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
        if (empty($data['thumbnail'])) {
            return redirect()->back()->withInput()->with('error', 'Thumbnail image is required.');
        }
        model(VideoModel::class)->update($id, $data);

        return redirect()->to('/admin/videos')->with('success', 'Video updated.');
    }

    public function delete($id)
    {
        model(VideoModel::class)->delete($id);

        return redirect()->to('/admin/videos')->with('success', 'Video deleted.');
    }

    private function collect(): array
    {
        $uploader  = new ImageUploader();
        $thumbnail = trim((string) $this->request->getPost('thumbnail'));
        $uploaded  = $uploader->upload($this->request->getFile('thumbnail_file'), 'videos');
        if ($uploaded) {
            $thumbnail = $uploaded;
        }

        return [
            'title'        => $this->request->getPost('title'),
            'youtube_id'   => $this->request->getPost('youtube_id'),
            'thumbnail'    => $thumbnail,
            'project_name' => $this->request->getPost('project_name'),
            'category'     => $this->request->getPost('category'),
        ];
    }
}
