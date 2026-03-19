# SOMA Archives

Health blog built on [Statamic](https://statamic.com) — German-first, bold editorial design.

---

## Local Setup (one-time)

You need **PHP 8.2+** and **Composer** installed on your machine.
No Node.js or build step required — the CSS is plain and pre-compiled.

```bash
# 1. Clone the repo
git clone https://github.com/YOUR_USERNAME/soma-archives.git
cd soma-archives

# 2. Install PHP dependencies
composer install

# 3. Copy and configure environment
cp .env.example .env
php artisan key:generate

# 4. Create your admin account
php artisan statamic:make:user

# 5. Start local server
php artisan serve
```

Visit **http://localhost:8000** to see the site.
Visit **http://localhost:8000/cp** to access the admin panel.

---

## Content Management

All content is managed through the Statamic Control Panel at `/cp`.

| What | Where in CP |
|------|------------|
| Write a new article | Collections → Artikel → New |
| Edit homepage | Collections → Seiten → Startseite |
| Add your photo | Assets → Upload image → use in template |
| Edit categories | Taxonomies → Kategorien |
| Edit navigation | Navigation → Hauptnavigation |

### Adding your photo to the homepage

1. Go to CP → Assets → Upload your photo
2. Open `resources/views/home.antlers.html`
3. Replace the empty `hero-img-frame` div with your image tag

---

## Newsletter Integration

The newsletter forms currently point to `action="#"`.
Replace with your newsletter provider's form action URL.

Recommended providers:
- **Kit (formerly ConvertKit)** — great for creators
- **Brevo (formerly Sendinblue)** — generous free tier, EU servers
- **Mailchimp** — widely used, easy setup

Search for "[Provider] embed form" and paste their action URL into:
- `resources/views/home.antlers.html` (home newsletter form)
- `resources/views/pages/newsletter.antlers.html` (newsletter page form)
- `resources/views/collections/artikel/show.antlers.html` (inline article form)

---

## Deploying to Production

### Recommended: Laravel Forge + DigitalOcean

1. Create a server on [DigitalOcean](https://digitalocean.com) (€6/month droplet is fine to start)
2. Use [Laravel Forge](https://forge.laravel.com) to manage it (€12/month)
3. Connect your GitHub repo in Forge — it auto-deploys on every push

### Alternative: Shared Hosting (with PHP 8.2+)

1. Upload all files via FTP
2. Run `composer install --no-dev` on the server
3. Point your domain's document root to the `public/` folder
4. Set up a cron job for `php artisan schedule:run`

### Push to GitHub

```bash
git init
git add .
git commit -m "Initial Soma Archives build"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/soma-archives.git
git push -u origin main
```

---

## SEO

SEO Pro is included. Configure it in CP → Utilities → SEO Pro.

- Set your default meta title format: `{title} | SOMA`
- Add your site description
- Configure Open Graph image defaults
- Submit your sitemap to Google Search Console: `yourdomain.com/sitemap.xml`

---

## Categories (Launch Plan)

**Phase 1 — Launch with these 4:**
- `/stressmanagement/` — highest SEO opportunity
- `/hormongesundheit/` — growing fast, underserved
- `/yoga/` — core expertise
- `/schlaf/` — high volume, strong long-tail

**Phase 2 — Add in ~3 weeks:**
- `/bewegung/`
- `/ernaehrung/`
- `/meditation/`
- `/ayurveda/`

All 8 are already set up in the CMS — just start publishing to them.

---

## Tech Stack

- **CMS**: Statamic 5 (flat-file, no database needed)
- **Framework**: Laravel 11
- **Templates**: Antlers (Statamic's templating language)
- **CSS**: Custom (no Tailwind, no build step)
- **Fonts**: Playfair Display + Inter (Google Fonts)
- **SEO**: Statamic SEO Pro addon
