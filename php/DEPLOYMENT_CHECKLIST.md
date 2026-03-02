# PHP Deployment Checklist for Hostinger

## Before Uploading

- [ ] Update SMTP credentials in `send-consultation.php`
- [ ] Update logo URL fallback in `email-templates.php` (if needed)
- [ ] Test email functionality locally
- [ ] Verify all PHP files are error-free

## Files to Upload

### Required PHP Files:
- [ ] `Config.php`
- [ ] `EmailNotifier.php` (if not using Composer autoload)
- [ ] `email-templates.php`
- [ ] `send-consultation.php`
- [ ] `composer.json` (if using Composer)

### Dependencies:
- [ ] `vendor/` folder (upload entire folder)
  - OR install via Composer on server

## Post-Upload Configuration

### 1. File Permissions
```bash
chmod 644 *.php
chmod 755 .
```

### 2. Test PHP Execution
- Visit: `https://yourdomain.com/php/send-consultation.php`
- Should return JSON error (method not allowed) - this confirms PHP works

### 3. Verify Composer Dependencies
- Check if `vendor/autoload.php` exists
- If missing, run `composer install` via SSH

### 4. Test Email Sending
- Submit form from website
- Check both email inboxes
- Verify logo displays correctly

## Common Hostinger-Specific Issues

### Issue: Composer not available
**Solution:** Upload `vendor` folder manually from local machine

### Issue: SMTP port 587 blocked
**Solution:** Try port 465 with SSL, or use hosting's email service

### Issue: PHP version too old
**Solution:** In hPanel → PHP Configuration → Select PHP 7.4 or higher

### Issue: File upload size limits
**Solution:** Check PHP settings in hPanel or update `.htaccess`

## Security Notes

- Never commit SMTP passwords to version control
- Keep `Config.php` with restricted access
- Use environment variables for sensitive data in production
- Regularly update PHPMailer if security patches are released
