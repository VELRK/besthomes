<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?php use App\Libraries\ImageUploader; ?>
<div class="actions" style="margin-bottom:16px"><a class="btn" href="<?= site_url('admin/amenities/create') ?>">Add Amenity</a></div>
<div class="panel">
<table>
<thead><tr><th>ID</th><th>Title</th><th>Size</th><th>Image</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($amenities as $a): ?>
<?php $imgUrl = ImageUploader::publicUrl($a['image'] ?? ''); ?>
<tr>
    <td><?= (int) $a['id'] ?></td>
    <td><?= esc($a['title']) ?></td>
    <td><span class="badge"><?= esc($a['size']) ?></span></td>
    <td>
        <?php if ($imgUrl): ?>
            <img src="<?= esc($imgUrl) ?>" alt="" style="width:72px;height:54px;object-fit:cover;border-radius:8px;border:1px solid var(--line);display:block;">
        <?php else: ?>
            <span class="badge">No image</span>
        <?php endif; ?>
    </td>
    <td>
        <a class="btn small secondary" href="<?= site_url('admin/amenities/edit/' . $a['id']) ?>">Edit</a>
        <a class="btn small danger" href="<?= site_url('admin/amenities/delete/' . $a['id']) ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?= $this->endSection() ?>
