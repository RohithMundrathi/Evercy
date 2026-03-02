# Quick Deployment Checklist - Hostinger

## Pre-Deployment

- [ ] Backup current website (if any)
- [ ] Gather Hostinger FTP/hPanel credentials
- [ ] Note your domain name
- [ ] Prepare SMTP credentials (Gmail App Password or hosting email)

## Step 1: Upload Files (5-10 minutes)

### Via File Manager:
1. Login to hPanel: https://hpanel.hostinger.com
2. Go to **Files** → **File Manager**
3. Navigate to `public_html` folder
4. Upload all files maintaining folder structure:
   - `index.html`
   - `style.css`
   - `script.js`
   - `.htaccess`
   - `public/` folder (with all images)
   - `php/` folder (with all PHP files)

### Via FTP:
1. Use FileZilla or similar FTP client
2. Connect using Hostinger FTP credentials
3. Upload to `public_html` directory

## Step 2: Install Dependencies (2-3 minutes)

### Option A: Via SSH (if available)
```bash
cd public_html/php
composer install --no-dev --optimize-autoloader
```

### Option B: Upload vendor folder
- Upload the `vendor` folder from your local machine
- Ensure `vendor/autoload.php` exists

## Step 3: Configure SMTP (2 minutes)

Edit `php/send-consultation.php` (lines 64-66):

```php
'sender_email' => 'your-email@gmail.com',
'sender_password' => 'your-app-password',
'receiver_email' => 'business@yourdomain.com',
```

## Step 4: Update Logo URL (1 minute)

Edit `php/email-templates.php` - Update `getLogoUrl()` method fallback:
```php
return 'https://yourdomain.com/public/Logo.png';
```

## Step 5: Set Permissions (1 minute)

Via File Manager or SSH:
- Files: 644
- Directories: 755

## Step 6: Test (5 minutes)

1. Visit: `https://yourdomain.com/index.html`
2. Test form submission
3. Check both email inboxes
4. Verify logo displays in emails

## Common Issues & Quick Fixes

| Issue | Quick Fix |
|-------|-----------|
| 500 Error | Check PHP error logs in hPanel |
| Emails not sending | Verify SMTP credentials |
| Images not loading | Check file paths and permissions |
| Form not submitting | Check `php/send-consultation.php` permissions |

## Support

- Hostinger Support: https://www.hostinger.com/contact
- Check error logs: hPanel → Advanced → Error Log
