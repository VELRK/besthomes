<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
<form method="post" action="<?= site_url('admin/stats/update') ?>">
<?= csrf_field() ?>
<div class="form-grid">
    <div><label>Years Experience</label><input name="years_experience" value="<?= esc($stat['years_experience'] ?? '') ?>" required></div>
    <div><label>Happy Families</label><input name="happy_families" value="<?= esc($stat['happy_families'] ?? '') ?>" required></div>
    <div><label>Completed Projects</label><input name="completed_projects" value="<?= esc($stat['completed_projects'] ?? '') ?>" required></div>
    <div><label>Ongoing Projects</label><input name="ongoing_projects" value="<?= esc($stat['ongoing_projects'] ?? '') ?>" required></div>
    <div><label>Land Delivered</label><input name="land_delivered" value="<?= esc($stat['land_delivered'] ?? '') ?>" required></div>
</div>
<div class="actions"><button class="btn" type="submit">Update Stats</button></div>
</form>
</div>
<?= $this->endSection() ?>
