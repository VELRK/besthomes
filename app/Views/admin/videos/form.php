<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
<form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="form-grid">
    <div class="full"><label>Title</label><input name="title" value="<?= esc($video['title'] ?? '') ?>" required></div>
    <div><label>YouTube ID</label><input name="youtube_id" value="<?= esc($video['youtube_id'] ?? '') ?>" required></div>
    <div><label>Project Name</label><input name="project_name" value="<?= esc($video['project_name'] ?? '') ?>" required></div>
    <div><label>Category</label>
        <select name="category">
            <?php foreach (['Drone View','Walkthrough','Customer Experience'] as $c): ?>
                <option value="<?= $c ?>" <?= (($video['category'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <?= view('admin/partials/image_field', [
        'label'       => 'Thumbnail Image',
        'name'        => 'thumbnail',
        'value'       => $video['thumbnail'] ?? '',
        'required'    => true,
        'recommended' => '1280×720 px (16:9)',
    ]) ?>
</div>
<div class="actions">
    <button class="btn" type="submit">Save</button>
    <a class="btn secondary" href="<?= site_url('admin/videos') ?>">Cancel</a>
</div>
</form>
</div>
<?= $this->endSection() ?>
