# Hostinger SSH + GitHub deploy

Live site: https://besthomedevelopers.co.in/  
GitHub: https://github.com/VELRK/besthomes

SSH port is **65002**. Host, user, path, and private key are set directly in `.github/workflows/deploy-hostinger.yml`. GitHub Secrets are not used.

---

## 1. Add the public key in Hostinger (required once)

1. hPanel → **Advanced** → **SSH Access** (enable SSH)
2. **SSH Keys** → Import / Add
3. Paste:

```
ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIAheRrJJStprro8Oa+oKsxD6ZtEJ37WEIUK9Aq8syeMP github-actions-besthomes-hostinger
```

If SSH hostname in hPanel is not `besthomedevelopers.co.in`, change `REMOTE_HOST` in the workflow.

---

## 2. Local SSH config

```
Host hostinger-besthomes
  HostName besthomedevelopers.co.in
  User u221026474
  Port 65002
  IdentityFile C:\Users\shoba\.ssh\besthomes_hostinger
```

Test:

```powershell
ssh hostinger-besthomes
```

---

## 3. Pipeline

Push to `main` deploys automatically.

It does not overwrite:

- `app/Config/Database.php`
- `public/uploads/`
- `public/index.html` and `public/assets/`
