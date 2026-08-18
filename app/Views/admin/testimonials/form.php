<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
<form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="form-grid">
    <div><label>Name</label><input name="name" value="<?= esc($testimonial['name'] ?? '') ?>" required></div>
    <div><label>Role</label><input name="role" value="<?= esc($testimonial['role'] ?? '') ?>" required></div>
    <div><label>Location</label><input name="location" value="<?= esc($testimonial['location'] ?? '') ?>" required></div>
    <div><label>Rating</label><input type="number" min="1" max="5" name="rating" value="<?= esc($testimonial['rating'] ?? 5) ?>" required></div>
    <div><label>Video URL / YouTube ID</label><input name="video_url" value="<?= esc($testimonial['video_url'] ?? '') ?>"></div>

    <?= view('admin/partials/image_field', [
        'label'       => 'Avatar Image',
        'name'        => 'avatar',
        'value'       => $testimonial['avatar'] ?? '',
        'required'    => false,
        'recommended' => '400×400 px (square)',
    ]) ?>

    <div class="full"><label>Comment</label><textarea name="comment" required><?= esc($testimonial['comment'] ?? '') ?></textarea></div>
</div>
<div class="actions">
    <button class="btn" type="submit">Save</button>
    <a class="btn secondary" href="<?= site_url('admin/testimonials') ?>">Cancel</a>
</div>
</form>
</div>
<?= $this->endSection() ?>
