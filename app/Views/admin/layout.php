<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin') ?> | Best Homes Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3efe6;
            --panel: #fffdf8;
            --ink: #1c2a22;
            --muted: #5f6f64;
            --line: #d9d0c0;
            --brand: #1f6b4a;
            --brand-dark: #154c34;
            --accent: #c47a2c;
            --danger: #b42318;
            --ok: #067647;
            --shadow: 0 18px 40px rgba(28, 42, 34, 0.08);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "DM Sans", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(31,107,74,.12), transparent 28%),
                linear-gradient(180deg, #f7f3ea 0%, #efe7d8 100%);
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        .layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar {
            background: linear-gradient(180deg, #163528 0%, #1f6b4a 100%);
            color: #f5f0e6;
            padding: 28px 20px;
        }
        .brand {
            font-family: "Fraunces", serif;
            font-size: 1.45rem;
            line-height: 1.2;
            margin-bottom: 8px;
        }
        .brand small { display: block; font-family: "DM Sans", sans-serif; opacity: .7; font-size: .75rem; margin-top: 6px; letter-spacing: .04em; text-transform: uppercase; }
        .nav { margin-top: 32px; display: grid; gap: 6px; }
        .nav a {
            padding: 12px 14px;
            border-radius: 12px;
            color: rgba(255,255,255,.86);
            transition: .2s ease;
        }
        .nav a:hover, .nav a.active { background: rgba(255,255,255,.12); color: #fff; }
        .content { padding: 28px; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; gap: 16px; flex-wrap: wrap;
        }
        .topbar h1 {
            margin: 0;
            font-family: "Fraunces", serif;
            font-size: 2rem;
        }
        .card, .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat {
            padding: 20px;
        }
        .stat .label { color: var(--muted); font-size: .85rem; }
        .stat .value { font-family: "Fraunces", serif; font-size: 2rem; margin-top: 8px; color: var(--brand-dark); }
        .panel { padding: 20px; margin-bottom: 20px; }
        .panel h2 { margin: 0 0 16px; font-size: 1.15rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid var(--line); vertical-align: top; font-size: .94rem; }
        th { color: var(--muted); font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .04em; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 10px 14px; border-radius: 10px; border: 0; cursor: pointer;
            background: var(--brand); color: #fff; font-weight: 600; font-size: .9rem;
        }
        .btn:hover { background: var(--brand-dark); }
        .btn.secondary { background: #ece5d8; color: var(--ink); }
        .btn.danger { background: var(--danger); }
        .btn.small { padding: 7px 10px; font-size: .8rem; }
        .alert {
            padding: 12px 14px; border-radius: 12px; margin-bottom: 16px; font-size: .92rem;
        }
        .alert.success { background: #e8f8ef; color: var(--ok); }
        .alert.error { background: #fdecec; color: var(--danger); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid .full { grid-column: 1 / -1; }
        label { display: block; font-size: .85rem; color: var(--muted); margin-bottom: 6px; }
        input, select, textarea {
            width: 100%; padding: 12px 14px; border-radius: 12px;
            border: 1px solid var(--line); background: #fff; font: inherit; color: var(--ink);
        }
        textarea { min-height: 110px; resize: vertical; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 8px; }
        .badge {
            display: inline-block; padding: 4px 10px; border-radius: 999px;
            background: #ece5d8; font-size: .78rem; font-weight: 600;
        }
        .badge.new, .badge.unread { background: #fff1df; color: #9a5b12; }
        .upload-hint { margin: 0 0 10px; color: var(--muted); font-size: .82rem; }
        .upload-box {
            display: grid; grid-template-columns: 180px 1fr; gap: 16px; align-items: start;
            padding: 14px; border: 1px dashed var(--line); border-radius: 14px; background: #fff;
        }
        .upload-preview {
            width: 180px; height: 130px; border-radius: 12px; overflow: hidden;
            background: #ece5d8; display: grid; place-items: center; position: relative;
        }
        .upload-preview img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .upload-placeholder { color: var(--muted); font-size: .82rem; text-align: center; padding: 8px; }
        .upload-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .gallery-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px;
        }
        .gallery-item {
            position: relative; border-radius: 12px; overflow: hidden; background: #ece5d8;
            aspect-ratio: 4/3; border: 1px solid var(--line);
        }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .gallery-item .gallery-remove {
            position: absolute; top: 6px; right: 6px; width: 28px; height: 28px; border: 0;
            border-radius: 50%; background: rgba(180,35,24,.92); color: #fff; font-size: 18px;
            line-height: 1; cursor: pointer;
        }
        .gallery-item.is-new { outline: 2px solid var(--brand); }
        @media (max-width: 700px) {
            .upload-box { grid-template-columns: 1fr; }
            .upload-preview { width: 100%; }
        }
        .login-wrap {
            min-height: 100vh; display: grid; place-items: center; padding: 24px;
        }
        .login-card {
            width: min(420px, 100%);
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: var(--shadow);
            padding: 32px;
        }
        .login-card h1 {
            font-family: "Fraunces", serif;
            margin: 0 0 8px;
        }
        .login-card p { color: var(--muted); margin: 0 0 24px; }
        .stack { display: grid; gap: 14px; }
        @media (max-width: 980px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { padding-bottom: 10px; }
            .nav { grid-template-columns: repeat(2, 1fr); }
            .stats { grid-template-columns: 1fr 1fr; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<?php if (! empty($isLogin)): ?>
    <?= $this->renderSection('content') ?>
<?php else: ?>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            Best Homes
            <small>Admin Console</small>
        </div>
        <?php $uri = service('uri')->getPath(); ?>
        <nav class="nav">
            <a href="<?= site_url('admin/dashboard') ?>" class="<?= str_contains($uri, 'dashboard') || $uri === 'admin' || $uri === 'admin/' ? 'active' : '' ?>">Dashboard</a>
            <a href="<?= site_url('admin/projects') ?>" class="<?= str_contains($uri, 'projects') ? 'active' : '' ?>">Projects</a>
            <a href="<?= site_url('admin/enquiries') ?>" class="<?= str_contains($uri, 'enquiries') ? 'active' : '' ?>">Enquiries</a>
            <a href="<?= site_url('admin/contacts') ?>" class="<?= str_contains($uri, 'contacts') ? 'active' : '' ?>">Contacts</a>
            <a href="<?= site_url('admin/blogs') ?>" class="<?= str_contains($uri, 'blogs') ? 'active' : '' ?>">Blogs</a>
            <a href="<?= site_url('admin/testimonials') ?>" class="<?= str_contains($uri, 'testimonials') ? 'active' : '' ?>">Testimonials</a>
            <a href="<?= site_url('admin/videos') ?>" class="<?= str_contains($uri, 'videos') ? 'active' : '' ?>">Videos</a>
            <a href="<?= site_url('admin/amenities') ?>" class="<?= str_contains($uri, 'amenities') ? 'active' : '' ?>">Amenities</a>
            <a href="<?= site_url('admin/gallery') ?>" class="<?= str_contains($uri, 'gallery') ? 'active' : '' ?>">Gallery</a>
            <a href="<?= site_url('admin/stats') ?>" class="<?= str_contains($uri, 'stats') ? 'active' : '' ?>">Stats</a>
            <a href="<?= site_url('admin/logout') ?>">Logout</a>
        </nav>
    </aside>
    <main class="content">
        <div class="topbar">
            <h1><?= esc($title ?? 'Admin') ?></h1>
            <div>Signed in as <?= esc(session('admin_name') ?? 'Admin') ?></div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>
</div>
<?php endif; ?>
<script>
(function () {
  const MAX = 2 * 1024 * 1024;
  const OK = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];

  function validFile(file) {
    if (!file) return 'No file selected';
    if (file.size > MAX) return 'Image too large. Max 2 MB.';
    const type = (file.type || '').toLowerCase();
    const name = (file.name || '').toLowerCase();
    const okExt = /\.(jpe?g|png|webp)$/.test(name);
    if (type && OK.indexOf(type) === -1 && !okExt) return 'Invalid format. Use JPG, PNG or WEBP.';
    if (!type && !okExt) return 'Invalid format. Use JPG, PNG or WEBP.';
    return null;
  }

  function bindSingle(root) {
    const input = root.querySelector('input[type="file"]');
    const hidden = root.querySelector('.upload-path');
    const preview = root.querySelector('.upload-preview');
    const removeBtn = root.querySelector('.upload-remove');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
      const file = input.files && input.files[0];
      const err = validFile(file);
      if (err) { alert(err); input.value = ''; return; }
      const url = URL.createObjectURL(file);
      preview.innerHTML = '<img src="' + url + '" alt="Preview">';
      preview.classList.add('has-image');
      if (hidden) hidden.value = '';
      if (removeBtn) removeBtn.style.display = '';
    });

    if (removeBtn) {
      removeBtn.addEventListener('click', function () {
        input.value = '';
        if (hidden) hidden.value = '';
        preview.innerHTML = '<span class="upload-placeholder">No image selected</span>';
        preview.classList.remove('has-image');
        removeBtn.style.display = 'none';
      });
    }
  }

  function bindGallery(root) {
    const input = root.querySelector('input[type="file"]');
    const list = root.querySelector('[data-gallery-list]');
    if (!input || !list) return;

    list.addEventListener('click', function (e) {
      const btn = e.target.closest('.gallery-remove');
      if (!btn) return;
      const item = btn.closest('.gallery-item');
      if (item) item.remove();
    });

    input.addEventListener('change', function () {
      const files = Array.from(input.files || []);
      files.forEach(function (file) {
        const err = validFile(file);
        if (err) { alert(err + ' (' + file.name + ')'); return; }
        const url = URL.createObjectURL(file);
        const item = document.createElement('div');
        item.className = 'gallery-item is-new';
        item.innerHTML = '<img src="' + url + '" alt="New"><button type="button" class="gallery-remove" title="Remove">&times;</button>';
        // Keep file on a DataTransfer clone via named input clone is hard; use FormData later.
        // Store file reference on element for submit rebuild.
        item._file = file;
        list.appendChild(item);
      });
      // Clear input so same file can be re-selected; rebuild files[] before submit
      input.value = '';
      rebuildGalleryInput(root);
    });

    const form = root.closest('form');
    if (form && !form._galleryBound) {
      form._galleryBound = true;
      form.addEventListener('submit', function () {
        document.querySelectorAll('[data-upload="gallery"]').forEach(rebuildGalleryInput);
      });
    }
  }

  function rebuildGalleryInput(root) {
    const input = root.querySelector('input[type="file"]');
    const list = root.querySelector('[data-gallery-list]');
    if (!input || !list || !window.DataTransfer) return;
    const dt = new DataTransfer();
    list.querySelectorAll('.gallery-item.is-new').forEach(function (item) {
      if (item._file) dt.items.add(item._file);
    });
    input.files = dt.files;
  }

  document.querySelectorAll('[data-upload="single"]').forEach(bindSingle);
  document.querySelectorAll('[data-upload="gallery"]').forEach(bindGallery);

  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      const required = form.querySelectorAll('.upload-path[data-required="1"]');
      for (let i = 0; i < required.length; i++) {
        const hidden = required[i];
        const root = hidden.closest('[data-upload="single"]');
        const fileInput = root ? root.querySelector('input[type="file"]') : null;
        const hasFile = fileInput && fileInput.files && fileInput.files.length;
        if (!hidden.value && !hasFile) {
          e.preventDefault();
          alert('Please upload a required image.');
          return false;
        }
      }
    });
  });
})();
</script>
</body>
</html>
