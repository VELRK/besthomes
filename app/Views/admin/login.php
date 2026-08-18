<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Best Homes Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;700&display=swap" rel="stylesheet">
    <style>
        :root { --panel:#fffdf8; --ink:#1c2a22; --muted:#5f6f64; --line:#d9d0c0; --brand:#1f6b4a; --brand-dark:#154c34; --danger:#b42318; }
        body { margin:0; font-family:"DM Sans",sans-serif; color:var(--ink); min-height:100vh; display:grid; place-items:center; background:radial-gradient(circle at top left, rgba(31,107,74,.14), transparent 30%), linear-gradient(180deg,#f7f3ea,#efe7d8); }
        .card { width:min(420px,92vw); background:var(--panel); border:1px solid var(--line); border-radius:22px; box-shadow:0 18px 40px rgba(28,42,34,.08); padding:32px; }
        h1 { font-family:"Fraunces",serif; margin:0 0 8px; }
        p { color:var(--muted); margin:0 0 24px; }
        label { display:block; font-size:.85rem; color:var(--muted); margin-bottom:6px; }
        input { width:100%; padding:12px 14px; border-radius:12px; border:1px solid var(--line); font:inherit; margin-bottom:14px; box-sizing:border-box; }
        .btn { width:100%; padding:12px 14px; border:0; border-radius:10px; background:var(--brand); color:#fff; font-weight:600; cursor:pointer; }
        .btn:hover { background:var(--brand-dark); }
        .alert { padding:12px 14px; border-radius:12px; margin-bottom:16px; background:#fdecec; color:var(--danger); }
    </style>
</head>
<body>
<div class="card">
    <h1>Best Homes Admin</h1>
    <p>Sign in to manage projects, leads and content.</p>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= site_url('admin/login') ?>">
        <?= csrf_field() ?>
        <label>Email</label>
        <input type="email" name="email" value="<?= esc(old('email', 'admin@besthomes.com')) ?>" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button class="btn" type="submit">Login</button>
    </form>
</div>
</body>
</html>
