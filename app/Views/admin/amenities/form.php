<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
<form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="form-grid">
    <div class="full"><label>Title</label><input name="title" value="<?= esc($amenity['title'] ?? '') ?>" required></div>
    <div><label>Size</label>
        <select name="size">
            <?php foreach (['small', 'large'] as $s): ?>
                <option value="<?= $s ?>" <?= (($amenity['size'] ?? 'small') === $s) ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <?= view('admin/partials/image_field', [
        'label'       => 'Image',
        'name'        => 'image',
        'value'       => $amenity['image'] ?? '',
        'required'    => true,
        'recommended' => '800×600 px',
    ]) ?>
</div>
<div class="actions">
    <button class="btn" type="submit">Save</button>
    <a class="btn secondary" href="<?= site_url('admin/amenities') ?>">Cancel</a>
</div>
</form>
</div>
<?= $this->endSection() ?>
