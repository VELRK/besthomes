# Hostinger SSH + GitHub deploy

Live site: https://besthomedevelopers.co.in/

GitHub: https://github.com/VELRK/besthomes

Hostinger SSH uses **port 65002**, not 22.

---

## 1. Add the public key in Hostinger

1. Hostinger hPanel → **Advanced** → **SSH Access** (enable SSH if asked)
2. Open **SSH Keys** / **Import key**
3. Paste the public key from `C:\Users\shoba\.ssh\besthomes_hostinger.pub`
4. Save

Confirm the SSH hostname shown in hPanel (often `besthomedevelopers.co.in` or `ssh.hostinger.com`).

---

## 2. Add GitHub Actions secrets

Repo → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**

| Secret | Value |
|--------|--------|
| `HOSTINGER_HOST` | SSH hostname from hPanel (try `besthomedevelopers.co.in`) |
| `HOSTINGER_USER` | `u221026474` |
| `HOSTINGER_PORT` | `65002` |
| `HOSTINGER_PATH` | `/home/u221026474/domains/besthomedevelopers.co.in/public_html` |
| `HOSTINGER_SSH_KEY` | Full private key from `C:\Users\shoba\.ssh\besthomes_hostinger` (including `-----BEGIN` and `-----END`) |

If `HOSTINGER_PATH` is wrong, check File Manager. Sometimes it is `/home/u221026474/public_html`.

---

## 3. Local SSH config (already added)

```
Host hostinger-besthomes
  HostName besthomedevelopers.co.in
  User u221026474
  Port 65002
  IdentityFile ~/.ssh/besthomes_hostinger
```

Test from PowerShell:

```powershell
ssh hostinger-besthomes
```

Or:

```powershell
ssh -p 65002 -i $env:USERPROFILE\.ssh\besthomes_hostinger u221026474@besthomedevelopers.co.in
```

---

## 4. Pipeline

Every push to `main` runs `.github/workflows/deploy-hostinger.yml`.

It uploads PHP files over SSH and **does not overwrite**:

- `app/Config/Database.php` (Hostinger DB password stays on the server)
- `public/uploads/` (site images)
- `public/index.html` and `public/assets/` (React build)
- `vendor/` (Composer on the server if available)

Keep Hostinger database settings only on the server. Do not put the DB password in GitHub.
