<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="actions" style="margin-bottom:16px">
    <a class="btn" href="<?= site_url('admin/projects/create') ?>">Add Project</a>
</div>

<div class="panel">
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Title</th><th>Location</th><th>Type</th><th>Price</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($projects as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><?= esc($p['title']) ?></td>
                <td><?= esc($p['location']) ?></td>
                <td><?= esc($p['property_type']) ?></td>
                <td><?= esc($p['price']) ?></td>
                <td><span class="badge"><?= esc($p['status']) ?></span></td>
                <td>
                    <a class="btn small secondary" href="<?= site_url('admin/projects/edit/' . $p['id']) ?>">Edit</a>
                    <a class="btn small danger" href="<?= site_url('admin/projects/delete/' . $p['id']) ?>" onclick="return confirm('Delete this project?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
