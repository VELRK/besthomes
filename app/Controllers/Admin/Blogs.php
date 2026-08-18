<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageUploader;
use App\Models\BlogModel;

class Blogs extends BaseController
{
    public function index()
    {
        return view('admin/blogs/index', [
            'title' => 'Blogs',
            'blogs' => model(BlogModel::class)->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/blogs/form', [
            'title'  => 'Add Blog',
            'blog'   => null,
            'action' => site_url('admin/blogs/store'),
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
            return redirect()->back()->withInput()->with('error', 'Banner image is required.');
        }
        model(BlogModel::class)->insert($data);

        return redirect()->to('/admin/blogs')->with('success', 'Blog created.');
    }

    public function edit($id)
    {
        $blog = model(BlogModel::class)->find($id);
        if (! $blog) {
            return redirect()->to('/admin/blogs')->with('error', 'Blog not found.');
        }

        return view('admin/blogs/form', [
            'title'  => 'Edit Blog',
            'blog'   => $blog,
            'action' => site_url('admin/blogs/update/' . $id),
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
            return redirect()->back()->withInput()->with('error', 'Banner image is required.');
        }
        model(BlogModel::class)->update($id, $data);

        return redirect()->to('/admin/blogs')->with('success', 'Blog updated.');
    }

    public function delete($id)
    {
        model(BlogModel::class)->delete($id);

        return redirect()->to('/admin/blogs')->with('success', 'Blog deleted.');
    }

    private function collect(): array
    {
        $uploader = new ImageUploader();
        $image    = trim((string) $this->request->getPost('image'));
        $uploaded = $uploader->upload($this->request->getFile('image_file'), 'blogs');
        if ($uploaded) {
            $image = $uploaded;
        }

        return array_merge([
            'title'     => $this->request->getPost('title'),
            'summary'   => $this->request->getPost('summary'),
            'category'  => $this->request->getPost('category'),
            'date'      => $this->request->getPost('date'),
            'author'    => $this->request->getPost('author'),
            'read_time' => $this->request->getPost('read_time'),
            'image'     => $image,
            'content'   => $this->request->getPost('content'),
        ], \App\Models\BlogModel::seoFromRequest($this->request));
    }
}
