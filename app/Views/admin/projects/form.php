<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<?php
$features = '';
$imagesArr = [];
if ($project) {
    $f = json_decode($project['features'] ?? '[]', true) ?: [];
    $imagesArr = json_decode($project['images'] ?? '[]', true) ?: [];
    $features = implode("\n", $f);
}
?>

<div class="panel">
<form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="form-grid">
        <div><label>Title</label><input name="title" value="<?= esc($project['title'] ?? '') ?>" required></div>
        <div><label>Location</label><input name="location" value="<?= esc($project['location'] ?? '') ?>" required></div>
        <div><label>Total Plots</label><input name="total_plots" value="<?= esc($project['total_plots'] ?? '') ?>" required></div>
        <div><label>Property Type</label>
            <select name="property_type">
                <?php foreach (['Plots','Ready to Move','Villas'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= (($project['property_type'] ?? '') === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div><label>Available Size</label><input name="available_size" value="<?= esc($project['available_size'] ?? '') ?>" required></div>
        <div><label>Price</label><input name="price" value="<?= esc($project['price'] ?? '') ?>" required></div>
        <div><label>Possession</label><input name="possession" value="<?= esc($project['possession'] ?? '') ?>" required></div>
        <div><label>Configuration</label><input name="configuration" value="<?= esc($project['configuration'] ?? '') ?>" required></div>
        <div><label>Status</label>
            <select name="status">
                <option value="ongoing" <?= (($project['status'] ?? '') === 'ongoing') ? 'selected' : '' ?>>ongoing</option>
                <option value="completed" <?= (($project['status'] ?? '') === 'completed') ? 'selected' : '' ?>>completed</option>
            </select>
        </div>
        <div><label>YouTube ID</label><input name="youtube_id" value="<?= esc($project['youtube_id'] ?? '') ?>"></div>
        <div class="full"><label>Description</label><textarea name="description" required><?= esc($project['description'] ?? '') ?></textarea></div>

        <?= view('admin/partials/image_field', [
            'label'       => 'Thumbnail Image',
            'name'        => 'image',
            'value'       => $project['image'] ?? '',
            'required'    => true,
            'recommended' => '1200×800 px',
        ]) ?>

        <?= view('admin/partials/gallery_field', [
            'label'       => 'Gallery Images',
            'name'        => 'images',
            'values'      => $imagesArr,
            'recommended' => '1200×800 px',
        ]) ?>

        <div class="full"><label>Features (one per line)</label><textarea name="features"><?= esc($features) ?></textarea></div>
        <div class="full"><label>Map Embed URL</label><textarea name="map_embed_url"><?= esc($project['map_embed_url'] ?? '') ?></textarea></div>

        <?= view('admin/partials/seo_fields', ['row' => $project ?? []]) ?>
    </div>
    <div class="actions">
        <button class="btn" type="submit">Save Project</button>
        <a class="btn secondary" href="<?= site_url('admin/projects') ?>">Cancel</a>
    </div>
</form>
</div>

<?= $this->endSection() ?>
