# Best Homes — Server Deployment (original domain)

## GitHub → Hostinger pipeline

Repo: https://github.com/VELRK/besthomes

Push to `main` deploys over SSH (port **65002**). Full steps: [.github/HOSTINGER.md](.github/HOSTINGER.md)

Do not commit Hostinger database passwords. Pipeline skips `app/Config/Database.php` and `public/uploads/`.


---

## Folder layout on server

Upload the PHP project **into `public_html/`** (not into a `besthomes` subfolder).

```
public_html/                    ← CodeIgniter root
├── app/
├── database/
├── public/                     ← served at https://besthomedevelopers.co.in/
│   ├── index.php               ← CodeIgniter (keep)
│   ├── index.html              ← React build
│   ├── assets/                 ← React images + JS/CSS
│   ├── uploads/                ← Admin uploaded images
│   └── .htaccess
├── vendor/                     ← composer install on server
├── writable/
├── .htaccess                   ← sends / to public/
└── index.php
```

Root `.htaccess` rewrites the domain to `public/`, so URLs stay clean:

| What | URL |
|------|-----|
| Website | https://besthomedevelopers.co.in/ |
| Admin | https://besthomedevelopers.co.in/admin/login |
| API | https://besthomedevelopers.co.in/api/v1 |

---

## Step 1 — Upload PHP backend

Upload these to `public_html/`:

```
app/
database/
public/index.php
public/.htaccess
public/robots.txt
public/uploads/
writable/
.htaccess
index.php
composer.json
composer.lock
spark
```

**Do not overwrite** if already working:

- `public/index.html`
- `public/assets/`
- `public/uploads/`

Then on the server:

```bash
cd public_html
composer install --no-dev
```

Set Hostinger MySQL user/password in `app/Config/Database.php`.

Run SQL in phpMyAdmin if needed:

- `database/seo_settings.sql`
- `database/amenities_gallery.sql`

---

## Step 2 — Upload frontend build

Local folder ready to upload:

```
c:\xampp\htdocs\besthome\server-upload\frontend\
```

Upload **contents** of that folder into:

```
public_html/public/
```

Must include:

- `index.html`
- full `assets/` folder (images + JS + CSS)

**Keep** `public/index.php`, `public/.htaccess`, and `public/uploads/`.

---

## URLs after upload

- Site: https://besthomedevelopers.co.in/
- Admin: https://besthomedevelopers.co.in/admin/login
- API: https://besthomedevelopers.co.in/api/v1

Admin: `admin@besthomes.com` / `admin123`

---

## PHP files changed for this domain

- `app/Config/App.php` — baseURL `https://besthomedevelopers.co.in/`
- `.htaccess` — rewrite domain root to `public/`
- `public/.htaccess` — SPA + API/admin routing
