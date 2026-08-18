# Best Homes Developers — Backend (CodeIgniter 4)

PHP API + Admin panel for [Best Homes website](https://besthomedevelopers.co.in/).

Frontend (React): https://github.com/idsdev22/besthomes-web — build locally, upload to `public/`.

**Full deployment guide:** see [DEPLOY.md](DEPLOY.md)

## Live URLs

- Website: https://besthomedevelopers.co.in/
- Admin: https://besthomedevelopers.co.in/admin/login
- API: https://besthomedevelopers.co.in/api/v1

## Local setup (XAMPP)

1. Import `database/besthomes.sql` in phpMyAdmin
2. Run `composer install`
3. Open http://localhost:8080/besthome/public/

## Admin

http://localhost:8080/besthome/public/admin/login  
`admin@besthomes.com` / `admin123`

## API

`http://localhost:8080/besthome/public/api/v1`

| Resource | Methods |
|----------|---------|
| `/projects` | GET, POST, PUT, DELETE |
| `/blogs` | GET, POST, PUT, DELETE |
| `/amenities` | GET, POST, PUT, DELETE |
| `/gallery` | GET, POST, PUT, DELETE |
| `/enquiries` | GET, POST, PUT, DELETE |
| `/contacts` | GET, POST, PUT, DELETE |
| `/testimonials` | GET, POST, PUT, DELETE |
| `/videos` | GET, POST, PUT, DELETE |
| `/stats` | GET, PUT |

Projects and blogs include a `seo` object in API responses.
