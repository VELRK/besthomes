<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="actions" style="margin-bottom:16px"><a class="btn" href="<?= site_url('admin/blogs/create') ?>">Add Blog</a></div>
<div class="panel">
<table>
<thead><tr><th>ID</th><th>Title</th><th>Category</th><th>Date</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($blogs as $b): ?>
<tr>
    <td><?= (int) $b['id'] ?></td>
    <td><?= esc($b['title']) ?></td>
    <td><?= esc($b['category']) ?></td>
    <td><?= esc($b['date']) ?></td>
    <td>
        <a class="btn small secondary" href="<?= site_url('admin/blogs/edit/' . $b['id']) ?>">Edit</a>
        <a class="btn small danger" href="<?= site_url('admin/blogs/delete/' . $b['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?= $this->endSection() ?>
