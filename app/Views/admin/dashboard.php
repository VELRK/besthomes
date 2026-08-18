<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div class="stats">
    <div class="card stat"><div class="label">Projects</div><div class="value"><?= (int) $projectsCount ?></div></div>
    <div class="card stat"><div class="label">Enquiries</div><div class="value"><?= (int) $enquiriesCount ?></div></div>
    <div class="card stat"><div class="label">Contacts</div><div class="value"><?= (int) $contactsCount ?></div></div>
    <div class="card stat"><div class="label">Blogs</div><div class="value"><?= (int) $blogsCount ?></div></div>
</div>

<div class="panel">
    <h2>New Enquiries</h2>
    <table>
        <thead><tr><th>Name</th><th>Project</th><th>Purpose</th><th>Phone</th></tr></thead>
        <tbody>
        <?php if (empty($newEnquiries)): ?>
            <tr><td colspan="4">No new enquiries.</td></tr>
        <?php else: foreach ($newEnquiries as $row): ?>
            <tr>
                <td><?= esc($row['name']) ?></td>
                <td><?= esc($row['project_name'] ?? '-') ?></td>
                <td><?= esc($row['purpose']) ?></td>
                <td><?= esc($row['phone']) ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<div class="panel">
    <h2>Unread Contacts</h2>
    <table>
        <thead><tr><th>Name</th><th>Subject</th><th>Email</th></tr></thead>
        <tbody>
        <?php if (empty($unreadContacts)): ?>
            <tr><td colspan="3">No unread messages.</td></tr>
        <?php else: foreach ($unreadContacts as $row): ?>
            <tr>
                <td><?= esc($row['name']) ?></td>
                <td><?= esc($row['subject']) ?></td>
                <td><?= esc($row['email']) ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
