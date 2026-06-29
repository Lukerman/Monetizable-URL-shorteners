# LinkSphere Pro Deployment Guide

LinkSphere Pro is designed to be easily deployed on both Enterprise Cloud instances (VPS/Dedicated) and standard Shared Hosting environments. It does not require Node.js, Composer, or CLI access, making it highly portable.

## Server Requirements
- PHP 8.3+
- MySQL 8.0+
- Redis (Optional, but highly recommended for the caching engine)
- Apache (with mod_rewrite) OR Nginx

## Deployment Steps (cPanel / Shared Hosting)

1. **Upload Files:** Upload all files from this directory to your `public_html` or document root.
2. **Directory Permissions:** Ensure the `storage` directory is writable (`chmod -R 775 storage`).
3. **Run Installer:** Navigate to `http://yourdomain.com/install.php` in your browser.
4. **Configure Database:** Fill in your MySQL database credentials and create your Super Admin account.
5. **Delete Installer:** For security, delete `public/install.php` once the installation is successful.

## Nginx Configuration

If you are using Nginx instead of Apache, add the following to your site configuration block:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/linksphere/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?url=$uri&$args;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
    }
}
```

*Note: For Nginx, ensure you map the root directory directly to the `public/` folder.*

## Background Tasks (Cron Jobs)

LinkSphere Pro uses web-triggered cron jobs to handle queued tasks like link expirations.

Add the following to your server's crontab or cPanel Cron Jobs section to run every minute:

```bash
* * * * * curl -s http://yourdomain.com/cron.php > /dev/null 2>&1
```

## Redis Caching Engine

The platform has a built-in Redis wrapper (`core/Cache.php`).
- If the Redis PHP extension is installed and running on `127.0.0.1:6379`, the redirect engine will automatically cache aliases for 10 minutes, bypassing the MySQL database for massive throughput.
- If Redis is unavailable, the application gracefully falls back to querying MySQL. No configuration is required.

## Post-Installation

Log in with your Super Admin account and navigate to the **Admin Panel** to configure:
1. **Site Settings:** Update your site name.
2. **Monetization Engine:** Paste your Ad Network Javascript (AdSense, Adsterra, etc.) to enable interstitial ads on monetized links.
3. **AI Integration:** Paste your OpenAI API Key to enable AI Link Titles and Optimization for your users.
4. **Billing Settings:** Configure your Stripe Public Key.
