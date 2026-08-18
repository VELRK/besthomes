<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="actions" style="margin-bottom:16px"><a class="btn" href="<?= site_url('admin/videos/create') ?>">Add Video</a></div>
<div class="panel">
<table>
<thead><tr><th>ID</th><th>Title</th><th>Project</th><th>Category</th><th>YouTube</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($videos as $v): ?>
<tr>
    <td><?= (int) $v['id'] ?></td>
    <td><?= esc($v['title']) ?></td>
    <td><?= esc($v['project_name']) ?></td>
    <td><?= esc($v['category']) ?></td>
    <td><?= esc($v['youtube_id']) ?></td>
    <td>
        <a class="btn small secondary" href="<?= site_url('admin/videos/edit/' . $v['id']) ?>">Edit</a>
        <a class="btn small danger" href="<?= site_url('admin/videos/delete/' . $v['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?= $this->endSection() ?>
