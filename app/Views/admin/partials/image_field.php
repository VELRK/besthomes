<?php
/**
 * Single image upload field with preview + remove.
 *
 * @var string $label
 * @var string $name          Hidden + file field base name
 * @var string|null $value    Existing path
 * @var string $hint
 * @var bool $required
 * @var string $recommended
 */
use App\Libraries\ImageUploader;

$name        = $name ?? 'image';
$label       = $label ?? 'Image';
$value       = $value ?? '';
$required    = ! empty($required);
$recommended = $recommended ?? '1200×800 px';
$hint        = $hint ?? ImageUploader::hint($recommended);
$uid         = 'up_' . preg_replace('/[^a-z0-9_]/i', '_', $name) . '_' . substr(md5($name . microtime()), 0, 6);
$previewUrl  = ImageUploader::publicUrl($value);
?>
<div class="upload-field full" data-upload="single" id="<?= esc($uid) ?>">
    <label><?= esc($label) ?><?= $required ? ' *' : '' ?></label>
    <p class="upload-hint"><?= esc($hint) ?></p>

    <div class="upload-box">
        <div class="upload-preview<?= $previewUrl ? ' has-image' : '' ?>">
            <?php if ($previewUrl): ?>
                <img src="<?= esc($previewUrl) ?>" alt="Preview">
            <?php else: ?>
                <span class="upload-placeholder">No image selected</span>
            <?php endif; ?>
        </div>
        <div class="upload-actions">
            <label class="btn secondary small upload-pick">
                Choose Image
                <input type="file" name="<?= esc($name) ?>_file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" hidden>
            </label>
            <button type="button" class="btn danger small upload-remove" <?= $previewUrl ? '' : 'style="display:none"' ?>>Remove</button>
        </div>
        <input type="hidden" name="<?= esc($name) ?>" value="<?= esc($value) ?>" class="upload-path" <?= $required ? 'data-required="1"' : '' ?>>
    </div>
</div>
