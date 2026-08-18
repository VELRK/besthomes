<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="panel">
<form method="post" action="<?= esc($action) ?>" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="form-grid">
    <div class="full"><label>Title</label><input name="title" value="<?= esc($blog['title'] ?? '') ?>" required></div>
    <div><label>Category</label>
        <select name="category">
            <?php foreach (['Design','Investment','Buying Guide'] as $c): ?>
                <option value="<?= $c ?>" <?= (($blog['category'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div><label>Date</label><input name="date" value="<?= esc($blog['date'] ?? '') ?>" required></div>
    <div><label>Author</label><input name="author" value="<?= esc($blog['author'] ?? 'Best Homes Developer') ?>" required></div>
    <div><label>Read Time</label><input name="read_time" value="<?= esc($blog['read_time'] ?? '5 min read') ?>" required></div>

    <?= view('admin/partials/image_field', [
        'label'       => 'Banner Image',
        'name'        => 'image',
        'value'       => $blog['image'] ?? '',
        'required'    => true,
        'recommended' => '1400×700 px',
    ]) ?>

    <div class="full"><label>Summary</label><textarea name="summary" required><?= esc($blog['summary'] ?? '') ?></textarea></div>
    <div class="full"><label>Content</label><textarea name="content" style="min-height:220px" required><?= esc($blog['content'] ?? '') ?></textarea></div>

    <?= view('admin/partials/seo_fields', ['row' => $blog ?? []]) ?>
</div>
<div class="actions">
    <button class="btn" type="submit">Save Blog</button>
    <a class="btn secondary" href="<?= site_url('admin/blogs') ?>">Cancel</a>
</div>
</form>
</div>
<?= $this->endSection() ?>
