<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Homes Developers API</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600&family=Fraunces:opsz,wght@9..144,700&display=swap" rel="stylesheet">
    <style>
        body { margin:0; font-family:"DM Sans",sans-serif; background:linear-gradient(180deg,#f7f3ea,#efe7d8); color:#1c2a22; min-height:100vh; display:grid; place-items:center; padding:24px; }
        .box { max-width:720px; background:#fffdf8; border:1px solid #d9d0c0; border-radius:22px; padding:36px; box-shadow:0 18px 40px rgba(28,42,34,.08); }
        h1 { font-family:"Fraunces",serif; margin:0 0 10px; }
        p { color:#5f6f64; }
        code { background:#ece5d8; padding:2px 6px; border-radius:6px; }
        a { color:#1f6b4a; font-weight:600; }
        ul { line-height:1.8; }
    </style>
</head>
<body>
<div class="box">
    <h1>Best Homes Developers</h1>
    <p>CodeIgniter 4 + MySQL backend is ready.</p>
    <ul>
        <li>Admin Panel: <a href="<?= site_url('admin/login') ?>">/admin/login</a></li>
        <li>API Base: <code>/api/v1</code></li>
        <li>Projects: <a href="<?= site_url('api/v1/projects') ?>">/api/v1/projects</a></li>
        <li>Amenities: <a href="<?= site_url('api/v1/amenities') ?>">/api/v1/amenities</a></li>
        <li>Gallery: <a href="<?= site_url('api/v1/gallery') ?>">/api/v1/gallery</a></li>
        <li>Blogs: <a href="<?= site_url('api/v1/blogs') ?>">/api/v1/blogs</a></li>
        <li>Stats: <a href="<?= site_url('api/v1/stats') ?>">/api/v1/stats</a></li>
    </ul>
    <p>Default admin: <code>admin@besthomes.com</code> / <code>admin123</code></p>
</div>
</body>
</html>
