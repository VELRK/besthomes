<?php
/**
 * SEO settings fields (projects / blogs).
 *
 * @var array|null $row  Existing record
 * @var string $prefix   Field name prefix (default seo_)
 */
$row = $row ?? [];
?>
<div class="full" style="margin-top:8px;padding-top:16px;border-top:1px solid var(--line)">
    <h2 style="margin:0 0 6px;font-size:1.1rem">SEO Settings</h2>
    <p class="upload-hint" style="margin-bottom:14px">Meta tags, Open Graph, custom head HTML and scripts for this page.</p>
</div>

<div><label>SEO Title</label>
    <input name="seo_title" value="<?= esc($row['seo_title'] ?? '') ?>" maxlength="255" placeholder="Page title for search engines">
</div>
<div><label>SEO Slug</label>
    <input name="seo_slug" value="<?= esc($row['seo_slug'] ?? '') ?>" maxlength="255" placeholder="url-friendly-slug">
</div>
<div class="full"><label>SEO Description</label>
    <textarea name="seo_description" placeholder="Meta description"><?= esc($row['seo_description'] ?? '') ?></textarea>
</div>
<div class="full"><label>SEO Keywords</label>
    <input name="seo_keywords" value="<?= esc($row['seo_keywords'] ?? '') ?>" maxlength="500" placeholder="keyword1, keyword2, keyword3">
</div>
<div><label>Canonical URL</label>
    <input name="seo_canonical_url" value="<?= esc($row['seo_canonical_url'] ?? '') ?>" placeholder="https://example.com/page">
</div>
<div><label>Robots</label>
    <select name="seo_robots">
        <?php
        $robots = $row['seo_robots'] ?? 'index,follow';
        foreach (['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'] as $opt):
        ?>
            <option value="<?= $opt ?>" <?= $robots === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="full" style="margin-top:4px"><strong style="font-size:.9rem;color:var(--muted)">Open Graph</strong></div>
<div><label>OG Title</label>
    <input name="seo_og_title" value="<?= esc($row['seo_og_title'] ?? '') ?>">
</div>
<div><label>OG Image URL</label>
    <input name="seo_og_image" value="<?= esc($row['seo_og_image'] ?? '') ?>" placeholder="/uploads/... or full URL">
</div>
<div class="full"><label>OG Description</label>
    <textarea name="seo_og_description"><?= esc($row['seo_og_description'] ?? '') ?></textarea>
</div>

<div class="full"><label>Head Tags (custom &lt;head&gt; HTML)</label>
    <textarea name="seo_head_tags" style="min-height:120px;font-family:ui-monospace,monospace;font-size:.85rem" placeholder='&lt;meta name="..." content="..."&gt;&#10;&lt;link rel="..." href="..."&gt;'><?= esc($row['seo_head_tags'] ?? '') ?></textarea>
</div>
<div class="full"><label>Header Scripts</label>
    <textarea name="seo_header_scripts" style="min-height:120px;font-family:ui-monospace,monospace;font-size:.85rem" placeholder="&lt;script&gt;...&lt;/script&gt;"><?= esc($row['seo_header_scripts'] ?? '') ?></textarea>
</div>
<div class="full"><label>Footer Scripts</label>
    <textarea name="seo_footer_scripts" style="min-height:120px;font-family:ui-monospace,monospace;font-size:.85rem" placeholder="&lt;script&gt;...&lt;/script&gt;"><?= esc($row['seo_footer_scripts'] ?? '') ?></textarea>
</div>
