<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="panel">
<table>
    <thead>
        <tr><th>ID</th><th>Name</th><th>Phone</th><th>Purpose</th><th>Project</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($enquiries as $row): ?>
        <tr>
            <td><?= (int) $row['id'] ?></td>
            <td>
                <strong><?= esc($row['name']) ?></strong><br>
                <small><?= esc($row['email']) ?></small><br>
                <small><?= esc($row['message'] ?? '') ?></small>
            </td>
            <td><?= esc($row['phone']) ?></td>
            <td><?= esc($row['purpose']) ?></td>
            <td><?= esc($row['project_name'] ?? '-') ?></td>
            <td>
                <form method="post" action="<?= site_url('admin/enquiries/status/' . $row['id']) ?>">
                    <?= csrf_field() ?>
                    <select name="status" onchange="this.form.submit()">
                        <?php foreach (['New','Contacted','Site Visit Scheduled','Closed'] as $s): ?>
                            <option value="<?= $s ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </td>
            <td><a class="btn small danger" href="<?= site_url('admin/enquiries/delete/' . $row['id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?= $this->endSection() ?>
