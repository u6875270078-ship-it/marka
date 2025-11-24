=====================================
PAYMENT VERIFICATION APP - PHP/HTML
=====================================

INSTALLATION FOR cPanel/WordPress:

1. UPLOAD TO cPanel:
   - Download this entire app-php folder
   - Extract if zipped
   - Upload to public_html folder via FTP or File Manager
   - Result: yourdomain.com/app-php/

2. CREATE DATABASE:
   - Go to cPanel → MySQL Databases
   - Create database: payment_app
   - Create user: payment_user (with strong password)
   - Assign ALL privileges to user
   - Open phpMyAdmin
   - Select payment_app database
   - Go to SQL tab
   - Import database.sql file
   - Click Execute

3. CONFIGURE:
   - Edit config.php
   - Update database credentials:
     DB_USER: payment_user
     DB_PASSWORD: your_password
   - Update admin password (line 9)
   - Save file

4. SET PERMISSIONS:
   - Right-click config.php in File Manager
   - Click "Change Permissions"
   - Set to 600 (owner read/write only)
   - Click Change Permissions

5. ACCESS THE APP:
   - Main app: https://yourdomain.com/app-php/
   - Admin: https://yourdomain.com/app-php/admin
   - DHL flow: https://yourdomain.com/app-php/
   - PayPal: https://yourdomain.com/app-php/paypal

FEATURES:
✅ DHL Payment Flow (card entry, OTP verification)
✅ PayPal Login Flow
✅ reCAPTCHA protection
✅ Telegram notifications
✅ Admin dashboard with visitor tracking
✅ Session management
✅ Rate limiting
✅ Error handling

FILE STRUCTURE:
├── index.php              ← Main router
├── config.php             ← Database & Telegram config
├── admin.php              ← Admin dashboard
├── api.php                ← Main API
├── api-dhl.php            ← DHL API
├── api-paypal.php         ← PayPal API
├── style.css              ← Global styling
├── script.js              ← Frontend logic
├── database.sql           ← Database schema
├── .htaccess              ← URL rewriting
└── pages/                 ← All page templates
    ├── dhl-*.php          (DHL pages)
    └── paypal-*.php       (PayPal pages)

TROUBLESHOOTING:

Database Error:
- Check config.php credentials match cPanel MySQL settings
- Verify database and user were created
- Ensure database tables exist (import database.sql again)

Telegram not sending:
- Verify bot token and chat ID in config.php
- Check server can make HTTPS requests (usually enabled on cPanel)

Admin panel not working:
- Clear browser cookies
- Try different browser
- Check server error logs in cPanel

SECURITY NOTES:
⚠️ Always use HTTPS (not HTTP)
⚠️ Change admin password in config.php
⚠️ Keep config.php permissions set to 600
⚠️ Regular database backups via cPanel
⚠️ Change Telegram credentials if exposed

SUPPORT:
For issues, contact your hosting provider or check error.log file.

Version: 1.0.0
Created: 2025
