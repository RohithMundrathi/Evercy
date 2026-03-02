# Deployment Guide for Evercy Water Website - Hostinger

This guide will help you deploy your Evercy Water website to Hostinger web hosting.

## Prerequisites

- Hostinger hosting account (shared hosting, VPS, or cloud)
- FTP/SFTP credentials or File Manager access
- Domain name configured
- PHP 7.4+ enabled on your hosting

## Step 1: Prepare Files for Upload

### Files to Upload

Upload the following files and folders to your Hostinger hosting:

```
Water-bottle-siddipet/
├── index.html
├── style.css
├── script.js
├── .htaccess
├── public/          (entire folder with all images)
│   ├── Logo.png
│   ├── Logo.ico
│   ├── bottles/
│   └── ... (all other images)
└── php/             (entire folder)
    ├── Config.php
    ├── EmailNotifier.php
    ├── email-templates.php
    ├── send-consultation.php
    ├── composer.json
    └── vendor/       (if using Composer)
```

## Step 2: Upload Files via File Manager or FTP

### Option A: Using Hostinger File Manager

1. **Login to Hostinger hPanel**
   - Go to https://hpanel.hostinger.com
   - Login with your credentials

2. **Access File Manager**
   - Navigate to **Files** → **File Manager**
   - Go to `public_html` directory (or your domain's root directory)

3. **Upload Files**
   - Click **Upload** button
   - Select all files and folders
   - Wait for upload to complete

### Option B: Using FTP Client (FileZilla, WinSCP, etc.)

1. **Get FTP Credentials**
   - In hPanel, go to **Files** → **FTP Accounts**
   - Note your FTP host, username, and password

2. **Connect via FTP**
   - Host: `ftp.yourdomain.com` or IP address
   - Username: Your FTP username
   - Password: Your FTP password
   - Port: 21 (or 22 for SFTP)

3. **Upload Files**
   - Navigate to `public_html` directory
   - Upload all files maintaining the folder structure

## Step 3: Install PHP Dependencies

### Via SSH (if available) or File Manager Terminal

1. **Access Terminal/SSH**
   - In hPanel, go to **Advanced** → **SSH Access**
   - Enable SSH if not already enabled
   - Note your SSH credentials

2. **Install Composer Dependencies**
   ```bash
   cd public_html/php
   composer install --no-dev --optimize-autoloader
   ```

### Alternative: Manual Upload

If SSH is not available:
- Upload the `vendor` folder from your local machine
- Make sure `vendor/autoload.php` exists

## Step 4: Configure SMTP Settings

### Update SMTP Credentials

Edit `php/send-consultation.php` and update the SMTP configuration:

```php
$config = new Config([
    'smtp_host' => 'smtp.gmail.com',  // or your email provider's SMTP
    'smtp_port' => 587,
    'sender_email' => 'your-email@gmail.com',
    'sender_password' => 'your-app-password',
    'receiver_email' => 'business@yourdomain.com',
]);
```

### Or Use Environment Variables (Recommended)

Create a `.env` file in the `php` directory (if using environment variables):

```env
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SENDER_EMAIL=your-email@gmail.com
SENDER_PASSWORD=your-app-password
RECEIVER_EMAIL=business@yourdomain.com
```

## Step 5: Configure File Permissions

Set proper file permissions:

```bash
# Via SSH or File Manager
chmod 644 index.html
chmod 644 style.css
chmod 644 script.js
chmod 644 .htaccess
chmod 755 php/
chmod 644 php/*.php
chmod 755 public/
chmod 644 public/*
```

## Step 6: Update File Paths (if needed)

### Check .htaccess Configuration

Your `.htaccess` file should handle:
- PHP file execution
- URL rewriting (if needed)
- Security headers

### Update Logo URL in Email Templates

If your domain is different, update the logo URL fallback in `php/email-templates.php`:

```php
// In getLogoUrl() method, update the fallback:
return 'https://yourdomain.com/public/Logo.png';
```

## Step 7: Test the Deployment

### 1. Test Website Access
- Visit: `https://yourdomain.com/index.html`
- Check all images load correctly
- Test navigation

### 2. Test Form Submission
- Fill out the consultation form
- Submit and check for success message
- Verify emails are received

### 3. Check PHP Errors
- Check error logs in hPanel: **Advanced** → **Error Log**
- Fix any PHP errors that appear

## Step 8: Configure Domain and SSL

### Domain Configuration
1. In hPanel, go to **Domains** → **Manage**
2. Ensure your domain points to `public_html`
3. Add domain alias if needed

### SSL Certificate
1. In hPanel, go to **SSL** → **Free SSL**
2. Enable SSL for your domain
3. Force HTTPS redirect (update `.htaccess` if needed)

## Step 9: Security Considerations

### Protect Sensitive Files

1. **Move Config Outside Web Root** (Optional but Recommended)
   - Move `php/Config.php` outside `public_html`
   - Update paths in `send-consultation.php`

2. **Restrict PHP Directory Access**
   Add to `.htaccess`:
   ```apache
   # Prevent direct access to PHP files (except send-consultation.php)
   <FilesMatch "^(Config|EmailNotifier|email-templates)\.php$">
       Order Allow,Deny
       Deny from all
   </FilesMatch>
   ```

3. **Protect .env Files**
   ```apache
   <FilesMatch "^\.env">
       Order Allow,Deny
       Deny from all
   </FilesMatch>
   ```

## Step 10: Performance Optimization

### Enable Caching (Optional)

Add to `.htaccess`:
```apache
# Browser Caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/ico "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

### Enable Gzip Compression

```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>
```

## Troubleshooting

### Issue: PHP files not executing

**Solution:**
- Check PHP version in hPanel (should be 7.4+)
- Ensure `.htaccess` allows PHP execution
- Check file permissions (should be 644 for files, 755 for directories)

### Issue: Emails not sending

**Solution:**
- Verify SMTP credentials are correct
- Check if port 587 is open (some hosts block it)
- Try port 465 with SSL instead
- Check error logs in hPanel
- Verify PHPMailer is installed (`vendor` folder exists)

### Issue: Images not loading

**Solution:**
- Check file paths are correct
- Verify images are uploaded to `public/` folder
- Check file permissions (should be 644)
- Clear browser cache

### Issue: Form submission returns 500 error

**Solution:**
- Check PHP error logs
- Verify `php/send-consultation.php` has correct permissions
- Check SMTP credentials
- Ensure `vendor/autoload.php` exists

### Issue: "View entire message" in Gmail

**Solution:**
- This is usually due to email size or complex HTML
- Our templates are already optimized, but if it persists:
  - Check email size (should be under 102KB)
  - Simplify HTML further if needed

## Post-Deployment Checklist

- [ ] All files uploaded successfully
- [ ] Website loads correctly
- [ ] All images display properly
- [ ] Form submission works
- [ ] Business notification email received
- [ ] Sender confirmation email received
- [ ] Logo displays in emails
- [ ] Footer information is correct
- [ ] SSL certificate enabled
- [ ] File permissions set correctly
- [ ] Error logs checked (no critical errors)
- [ ] Mobile responsiveness tested
- [ ] Cross-browser compatibility tested

## Support Resources

- **Hostinger Support**: https://www.hostinger.com/contact
- **Hostinger Knowledge Base**: https://support.hostinger.com/
- **PHP Documentation**: https://www.php.net/docs.php
- **PHPMailer Documentation**: https://github.com/PHPMailer/PHPMailer

## Quick Deployment Commands (SSH)

If you have SSH access, you can use these commands:

```bash
# Navigate to web root
cd ~/public_html

# Set permissions
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;

# Install Composer dependencies
cd php
composer install --no-dev --optimize-autoloader

# Check PHP version
php -v

# Test email script (optional)
php php/test-email-direct.php
```

## Notes

- **Email Sending**: Make sure your hosting plan allows outbound SMTP connections
- **PHP Version**: Hostinger usually provides PHP 7.4+ by default
- **File Size Limits**: Check upload limits if you have large images
- **Execution Time**: Email sending might take a few seconds, ensure PHP execution time is adequate

## Need Help?

If you encounter issues during deployment:
1. Check Hostinger error logs
2. Enable PHP error display temporarily (for debugging)
3. Test email functionality separately
4. Contact Hostinger support for hosting-specific issues
