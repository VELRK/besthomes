<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="actions" style="margin-bottom:16px"><a class="btn" href="<?= site_url('admin/testimonials/create') ?>">Add Testimonial</a></div>
<div class="panel">
<table>
<thead><tr><th>ID</th><th>Name</th><th>Role</th><th>Rating</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($testimonials as $t): ?>
<tr>
    <td><?= (int) $t['id'] ?></td>
    <td><?= esc($t['name']) ?></td>
    <td><?= esc($t['role']) ?></td>
    <td><?= (int) $t['rating'] ?>/5</td>
    <td>
        <a class="btn small secondary" href="<?= site_url('admin/testimonials/edit/' . $t['id']) ?>">Edit</a>
        <a class="btn small danger" href="<?= site_url('admin/testimonials/delete/' . $t['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?= $this->endSection() ?>
