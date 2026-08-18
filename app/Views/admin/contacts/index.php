<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="panel">
<table>
    <thead>
        <tr><th>ID</th><th>Name</th><th>Subject</th><th>Message</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($contacts as $row): ?>
        <tr>
            <td><?= (int) $row['id'] ?></td>
            <td>
                <strong><?= esc($row['name']) ?></strong><br>
                <small><?= esc($row['email']) ?> | <?= esc($row['phone']) ?></small>
            </td>
            <td><?= esc($row['subject']) ?></td>
            <td><?= esc($row['message']) ?></td>
            <td>
                <form method="post" action="<?= site_url('admin/contacts/status/' . $row['id']) ?>">
                    <?= csrf_field() ?>
                    <select name="status" onchange="this.form.submit()">
                        <?php foreach (['Unread','In Progress','Resolved'] as $s): ?>
                            <option value="<?= $s ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </td>
            <td><a class="btn small danger" href="<?= site_url('admin/contacts/delete/' . $row['id']) ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<?= $this->endSection() ?>
