# Namecheap Upload Instructions

Everything is pre-built and packaged. You only need to upload and configure on Namecheap.

## What's ready locally

- Production PHP dependencies (`vendor/`, no dev packages)
- Built CSS/JS assets (`public/build/`)
- Production `.env` with file-based session/cache (no database needed)
- Modified `index.php` for Namecheap's `public_html` layout
- Zip file: `deploy/namecheap-upload.zip`

## Your steps on Namecheap

### 1. Log in to cPanel

Namecheap → **Hosting List** → **Manage** → **Go to cPanel**

### 2. Set PHP to 8.3 or higher

cPanel → **Select PHP Version** (or **MultiPHP Manager**)

- Select **PHP 8.3** or **8.4**
- Enable extensions if shown: `fileinfo`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`

### 3. Upload the zip

cPanel → **File Manager** → open your home folder (`/home/yourusername/`)

1. Click **Upload** and upload `deploy/namecheap-upload.zip`
2. After upload, right-click the zip → **Extract**
3. You should now have:
   - `/home/yourusername/portfolio/`  (Laravel app)
   - `/home/yourusername/public_html/` (website root — may merge with existing files)

**If you already have files in `public_html`:** back them up first, or extract only the `portfolio` folder and copy `public_html` contents manually.

### 4. Edit `.env` with your real domain

File Manager → `portfolio/.env` → **Edit**

Change this line:

```
APP_URL=https://YOUR_DOMAIN.com
```

Replace `YOUR_DOMAIN.com` with your actual domain (e.g. `https://michaelzaref.com`).

### Contact form email (required)

Form messages are emailed to **Mzaref90@gmail.com** via Gmail SMTP. Set this in `portfolio/.env`:

```
MAIL_PASSWORD=your-gmail-app-password
```

Create an App Password in Google Account → Security → 2-Step Verification → App passwords. Paste that 16-character password into `MAIL_PASSWORD` (not your normal Gmail password).

### 5. Set folder permissions

In File Manager, select each folder → **Permissions** → **Change Permissions**

| Folder | Permission | Recurse? |
|--------|------------|----------|
| `portfolio/storage` | **775** | Yes — all subfolders |
| `portfolio/bootstrap/cache` | **775** | Yes |

### 6. Enable SSL (HTTPS)

cPanel → **SSL/TLS Status** → run **AutoSSL** for your domain.

Wait a few minutes, then confirm `https://yourdomain.com` loads.

### 7. Test the site

Visit `https://yourdomain.com`

- Portfolio page should load with styling
- Submit the contact form — it should show a success message and you should receive an email at Mzaref90@gmail.com (requires `MAIL_PASSWORD` set)

### 8. If you get a 500 error

1. Edit `portfolio/.env` → temporarily set `APP_DEBUG=true`
2. Reload the page and read the error
3. Set `APP_DEBUG=false` again when done
4. Check `portfolio/storage/logs/laravel.log`

Common fixes:
- PHP version not 8.3+
- `storage/` or `bootstrap/cache/` not writable
- Incomplete upload (re-upload zip and extract again)

## Server folder layout (reference)

```
/home/yourusername/
├── portfolio/              ← Laravel (not directly web-accessible)
│   ├── app/
│   ├── vendor/
│   ├── .env
│   └── storage/            ← must be writable
└── public_html/            ← web root
    ├── index.php           ← points to ../portfolio/
    ├── .htaccess
    └── build/
```

## Updating the site later

On your computer:

```bash
composer install --optimize-autoloader --no-dev
npm run build
bash deploy/package.sh
```

Re-upload `deploy/namecheap-upload.zip`, extract, and overwrite — but **keep your existing `portfolio/.env`** (don't overwrite it with the template).
