# Production Deployment Checklist ✅

## 🔴 CRITICAL (Must Do Before Going Live)

### 1. Environment Configuration
- [ ] Change `APP_ENV=production` in `.env`
- [ ] Ensure `APP_DEBUG=false`
- [ ] Set correct `APP_URL` (your production domain)
- [ ] Generate new `APP_KEY` for production: `php artisan key:generate`

### 2. Database
- [ ] Set production database credentials in `.env`
- [ ] **Never use `root` with empty password in production**
- [ ] Create a dedicated database user with limited permissions
- [ ] Backup your database before deployment

### 3. PayPal Configuration
```env
PAYPAL_MODE=sandbox  # Start with sandbox for testing
PAYPAL_CLIENT_ID=your_sandbox_client_id
PAYPAL_CLIENT_SECRET=your_sandbox_client_secret
```
**For Live Payments:**
```env
PAYPAL_MODE=live
PAYPAL_CLIENT_ID=your_live_client_id
PAYPAL_CLIENT_SECRET=your_live_client_secret
```
- [ ] Create PayPal Developer Account: https://developer.paypal.com
- [ ] Create sandbox app for testing
- [ ] Create live app when ready for real payments

### 4. Email Configuration
- [ ] Verify MAIL_* settings work in production
- [ ] Test email sending (reservation confirmations)
- [ ] Never commit `.env` file with real passwords to Git

### 5. Security
- [ ] Add `.env` to `.gitignore` (should already be there)
- [ ] Change all default passwords
- [ ] Set proper file permissions on server (755 for folders, 644 for files)
- [ ] Ensure `storage/` and `bootstrap/cache/` are writable
- [ ] Set up HTTPS/SSL certificate (Let's Encrypt recommended)

### 6. Performance
- [ ] Run: `php artisan config:cache`
- [ ] Run: `php artisan route:cache`
- [ ] Run: `php artisan view:cache`
- [ ] Run: `composer install --optimize-autoloader --no-dev`

### 7. Database Migrations
```bash
# On production server:
php artisan migrate --force

# Generate booking numbers for existing reservations:
php artisan tinker
```
Then in tinker:
```php
$reservations = \App\Models\Reservation::whereNull('booking_number')->get();
foreach($reservations as $reservation) {
    $reservation->booking_number = 'BK-' . strtoupper(\Illuminate\Support\Str::random(8));
    $reservation->save();
}
exit
```

### 8. File Uploads
- [ ] Ensure `storage/app/public` is linked: `php artisan storage:link`
- [ ] Set proper permissions for uploads

## 🟡 RECOMMENDED

### 9. Logging & Monitoring
- [ ] Set `LOG_LEVEL=error` in production
- [ ] Set up log rotation for `storage/logs/`
- [ ] Consider external monitoring (Sentry, Bugsnag)

### 10. Queue Configuration (for better performance)
- [ ] Change `QUEUE_CONNECTION=database` or use Redis
- [ ] Set up queue worker: `php artisan queue:work`
- [ ] Configure supervisor to keep queue worker running

### 11. Session & Cache
- [ ] Consider Redis for sessions: `SESSION_DRIVER=redis`
- [ ] Consider Redis for cache: `CACHE_DRIVER=redis`

### 12. API Rate Limiting
- [ ] Review and adjust API rate limits in `app/Http/Kernel.php`
- [ ] Consider adding throttling for booking creation

### 13. Backup Strategy
- [ ] Set up automated database backups
- [ ] Set up file storage backups
- [ ] Test restore procedure

## 🟢 OPTIONAL BUT GOOD

### 14. Additional Security
- [ ] Enable CSRF protection (already enabled in Laravel)
- [ ] Review CORS settings in `config/cors.php`
- [ ] Consider adding 2FA for admin accounts
- [ ] Set up fail2ban on server

### 15. SEO & Performance
- [ ] Add robots.txt (already exists)
- [ ] Add sitemap.xml
- [ ] Enable Gzip compression on server
- [ ] Consider CDN for static assets

## 📋 Deployment Steps

### On Your Server:

1. **Clone Repository (without .env)**
```bash
git clone your-repo-url
cd admin
```

2. **Install Dependencies**
```bash
composer install --optimize-autoloader --no-dev
npm install
npm run build  # if using Vite for frontend
```

3. **Create .env File**
```bash
cp .env.example .env
nano .env  # Edit with production values
```

4. **Generate App Key**
```bash
php artisan key:generate
```

5. **Set Permissions**
```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

6. **Run Migrations**
```bash
php artisan migrate --force
```

7. **Link Storage**
```bash
php artisan storage:link
```

8. **Optimize**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

9. **Test Application**
- Visit your domain
- Test login
- Test booking creation
- Test payment flow (sandbox first!)
- Test email notifications

## 🔒 Sample Production .env

```env
APP_NAME=AaraServices
APP_ENV=production
APP_KEY=base64:your_generated_key_here
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_production_db
DB_USERNAME=your_db_user
DB_PASSWORD=your_strong_password_here

MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=hello@yourdomain.com
MAIL_PASSWORD=your_mail_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="hello@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

PAYPAL_MODE=sandbox  # Change to 'live' when ready
PAYPAL_CLIENT_ID=your_paypal_client_id
PAYPAL_CLIENT_SECRET=your_paypal_client_secret

QUEUE_CONNECTION=database
SESSION_DRIVER=file
CACHE_DRIVER=file
```

## ⚠️ NEVER Do This:
- ❌ Don't commit `.env` file to Git
- ❌ Don't use `APP_DEBUG=true` in production
- ❌ Don't use database root user with empty password
- ❌ Don't skip database backups
- ❌ Don't deploy without testing first

## ✅ Final Check
Before going live, test these scenarios:
1. Admin login
2. Staff login
3. Customer booking creation
4. PayPal payment (sandbox)
5. Email notifications
6. Booking status changes
7. Payment marking (manual)
8. API endpoints (if using mobile app)

---

**Ready to deploy?** Start with these 3 commands after setting up `.env`:
```bash
php artisan migrate --force
php artisan config:cache
php artisan storage:link
```
