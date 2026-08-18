<?php
/**
 * Multi image gallery upload with preview + remove.
 *
 * @var string $label
 * @var string $name
 * @var array $values
 * @var string $hint
 * @var string $recommended
 */
use App\Libraries\ImageUploader;

$name        = $name ?? 'images';
$label       = $label ?? 'Gallery Images';
$values      = is_array($values ?? null) ? array_values(array_filter($values)) : [];
$recommended = $recommended ?? '1200×800 px';
$hint        = $hint ?? ImageUploader::hint($recommended) . ' · You can select multiple files';
$uid         = 'gal_' . preg_replace('/[^a-z0-9_]/i', '_', $name) . '_' . substr(md5($name . microtime()), 0, 6);
?>
<div class="upload-field full" data-upload="gallery" id="<?= esc($uid) ?>">
    <label><?= esc($label) ?></label>
    <p class="upload-hint"><?= esc($hint) ?></p>

    <div class="gallery-grid" data-gallery-list>
        <?php foreach ($values as $i => $path): ?>
            <?php $url = ImageUploader::publicUrl($path); ?>
            <div class="gallery-item" data-existing="1">
                <img src="<?= esc($url) ?>" alt="Gallery <?= $i + 1 ?>">
                <input type="hidden" name="<?= esc($name) ?>_keep[]" value="<?= esc($path) ?>">
                <button type="button" class="gallery-remove" title="Remove">&times;</button>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="upload-actions" style="margin-top:12px">
        <label class="btn secondary small upload-pick">
            Add Images
            <input type="file" name="<?= esc($name) ?>_files[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple hidden>
        </label>
    </div>
</div>
