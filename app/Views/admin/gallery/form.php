<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
<form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="form-grid">
    <div class="full"><label>Title</label><input name="title" value="<?= esc($item['title'] ?? '') ?>" required></div>

    <?= view('admin/partials/image_field', [
        'label'       => 'Image',
        'name'        => 'image',
        'value'       => $item['image'] ?? '',
        'required'    => true,
        'recommended' => '1200×800 px',
    ]) ?>
</div>
<div class="actions">
    <button class="btn" type="submit">Save</button>
    <a class="btn secondary" href="<?= site_url('admin/gallery') ?>">Cancel</a>
</div>
</form>
</div>
<?= $this->endSection() ?>
