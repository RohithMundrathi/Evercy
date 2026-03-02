# Testing Guide for Evercy Consultation Form Email System

## Prerequisites

1. **SMTP Credentials**: You need valid SMTP credentials to send emails
2. **PHP Environment**: PHP 7.4+ with required extensions
3. **PHPMailer**: Should be installed via Composer (if using autoloader)

## Step 1: Configure SMTP Settings

### Option A: Environment Variables (Recommended for Production)

Set these environment variables on your server:
```bash
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SENDER_EMAIL=your-email@gmail.com
SENDER_PASSWORD=your-app-password
RECEIVER_EMAIL=your-business-email@gmail.com
```

### Option B: Direct Configuration (For Testing)

Edit `php/send-consultation.php` and update the Config array (lines 59-65):

```php
$config = new Config([
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'sender_email' => 'your-email@gmail.com',
    'sender_password' => 'your-app-password',
    'receiver_email' => 'your-business-email@gmail.com',
]);
```

## Step 2: Gmail Setup (If Using Gmail)

1. **Enable 2-Factor Authentication** on your Google account
2. **Generate App Password**:
   - Go to Google Account → Security
   - Under "2-Step Verification", click "App passwords"
   - Generate a new app password for "Mail"
   - Use this password (not your regular Gmail password)

## Step 3: Test the Form

### Method 1: Browser Testing

1. Open your website: `http://your-domain.com/index.html`
2. Scroll to the "Schedule A Consultation" form
3. Fill in all required fields:
   - Name: Test User
   - Mobile: 1234567890
   - Email: test@example.com (use a real email you can check)
   - City: Test City
   - State: Test State
   - Message: This is a test message
4. Click "Submit"
5. Check for:
   - Success message appears on the page
   - Form resets after submission
   - Check your email inbox (both sender and receiver emails)

### Method 2: Direct PHP Testing

Create a test file `php/test-email.php`:

```php
<?php
require_once __DIR__ . '/send-consultation.php';
```

Then simulate a POST request using curl or Postman.

### Method 3: Using Browser Developer Tools

1. Open browser DevTools (F12)
2. Go to Network tab
3. Submit the form
4. Check the response from `php/send-consultation.php`
5. Look for:
   - Status: 200 (success) or error codes
   - Response body: Should contain JSON with success/error message

## Step 4: Check Email Delivery

### Check Both Email Inboxes:

1. **Business Email (Receiver)**:
   - Should receive notification email with Evercy theme
   - Contains all form submission details
   - Check spam folder if not in inbox

2. **Sender Email (Form Submitter)**:
   - Should receive confirmation email with Evercy theme
   - Contains thank you message and next steps
   - Check spam folder if not in inbox

## Step 5: Verify Email Templates

### What to Check:

✅ **Business Notification Email**:
- Dark Evercy theme (#050505 background)
- Evercy logo/header
- Green alert banner
- All form fields displayed correctly
- Clickable phone and email links
- Timestamp displayed
- Footer with branding

✅ **Sender Confirmation Email**:
- Dark Evercy theme (#050505 background)
- Personalized greeting with name
- "What Happens Next?" section
- Contact information
- Footer with branding

## Troubleshooting

### Issue: Form submits but no emails received

**Check:**
1. SMTP credentials are correct
2. Check PHP error logs: `error_log` or server logs
3. Verify PHPMailer is installed
4. Check spam/junk folders
5. Verify email addresses are valid

**Debug Steps:**
- Enable SMTP debug in `EmailNotifier.php` (uncomment lines 36-40)
- Check browser console for JavaScript errors
- Check Network tab for API response errors

### Issue: "Method not allowed" error

**Solution:**
- Ensure form is submitting via POST method
- Check that `action` attribute points to correct path
- Verify `.htaccess` allows POST requests

### Issue: "Invalid email address" error

**Solution:**
- Check email format validation
- Ensure email field is not empty
- Verify email contains @ symbol

### Issue: SMTP Connection Failed

**Check:**
1. SMTP host and port are correct
2. Firewall allows outbound SMTP connections
3. For Gmail: App password is used (not regular password)
4. For other providers: Check their SMTP settings

### Issue: Emails go to spam

**Solutions:**
1. Set up SPF records for your domain
2. Configure DKIM signing
3. Use a professional email service (SendGrid, Mailgun, etc.)
4. Avoid spam trigger words in subject/content

## Testing Checklist

- [ ] SMTP credentials configured
- [ ] Form validation works (required fields)
- [ ] Form submits successfully
- [ ] Success message displays
- [ ] Form resets after submission
- [ ] Business receives notification email
- [ ] Sender receives confirmation email
- [ ] Both emails have Evercy theme
- [ ] Email links work (phone, email)
- [ ] Email displays correctly in different email clients
- [ ] Plain text fallback works
- [ ] Error handling works (test with invalid data)

## Quick Test Script

You can also test directly via command line:

```bash
cd php
php -r "
\$_POST['form_fields'] = [
    'name' => 'Test User',
    'phone' => '1234567890',
    'email' => 'test@example.com',
    'city' => 'Test City',
    'state' => 'Test State',
    'message' => 'Test message'
];
\$_SERVER['REQUEST_METHOD'] = 'POST';
require 'send-consultation.php';
"
```

## Email Client Testing

Test emails in different clients:
- Gmail (web and mobile)
- Outlook
- Apple Mail
- Mobile email apps

## Production Checklist

Before going live:
- [ ] Update SMTP credentials to production values
- [ ] Test with real email addresses
- [ ] Set up email monitoring/logging
- [ ] Configure error notifications
- [ ] Test spam score
- [ ] Set up email delivery monitoring
- [ ] Backup email templates

## Support

If you encounter issues:
1. Check PHP error logs
2. Enable SMTP debugging
3. Verify all dependencies are installed
4. Test SMTP connection separately
5. Check server permissions

