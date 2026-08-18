<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="actions" style="margin-bottom:16px"><a class="btn" href="<?= site_url('admin/gallery/create') ?>">Add Gallery Item</a></div>
<div class="panel">
<table>
<thead><tr><th>ID</th><th>Title</th><th>Image</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($gallery as $g): ?>
<tr>
    <td><?= (int) $g['id'] ?></td>
    <td><?= esc($g['title']) ?></td>
    <td style="max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= esc($g['image']) ?></td>
    <td>
        <a class="btn small secondary" href="<?= site_url('admin/gallery/edit/' . $g['id']) ?>">Edit</a>
        <a class="btn small danger" href="<?= site_url('admin/gallery/delete/' . $g['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?= $this->endSection() ?>
