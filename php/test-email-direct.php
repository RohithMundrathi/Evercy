<?php
/**
 * Direct Email Testing Script
 * 
 * This script allows you to test the email functionality directly
 * without going through the web form.
 * 
 * Usage: php test-email-direct.php
 */

declare(strict_types=1);

// Load required files
require_once __DIR__ . '/Config.php';
require_once __DIR__ . '/email-templates.php';

// Try to load Composer autoloader if available
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
} else {
    echo "\n❌ ERROR: PHPMailer is not installed!\n";
    echo "\nPlease install dependencies using Composer:\n";
    echo "1. Install Composer (if not installed): https://getcomposer.org/download/\n";
    echo "2. Run: composer install\n";
    echo "   OR\n";
    echo "   cd php\n";
    echo "   composer install\n";
    echo "\nAlternatively, you can install PHPMailer manually:\n";
    echo "composer require phpmailer/phpmailer\n\n";
    exit(1);
}

use Lns\Config;
use Lns\EmailNotifier;

echo "=== Evercy Email Testing Script ===\n\n";

// Test configuration
echo "Step 1: Configuration\n";
echo "Please enter your SMTP settings:\n\n";

// Get SMTP settings (you can hardcode these for testing)
$smtpHostInput = readline("SMTP Host [smtp.gmail.com]: ") ?: 'smtp.gmail.com';

// Auto-correct common mistakes: if user enters email instead of SMTP host
if (strpos($smtpHostInput, '@gmail.com') !== false || strpos($smtpHostInput, '@') !== false) {
    echo "⚠️  Warning: You entered an email address. Using smtp.gmail.com instead.\n";
    echo "   (SMTP Host should be the mail server, not your email address)\n\n";
    $smtpHost = 'smtp.gmail.com';
} else {
    $smtpHost = $smtpHostInput;
}

$smtpPort = (int)(readline("SMTP Port [587]: ") ?: '587');
$senderEmail = readline("Sender Email: ");
$senderPassword = readline("Sender Password (App Password for Gmail): ");
$receiverEmail = readline("Receiver Email (Business Email): ");
$testEmail = readline("Test Email (Sender Email for confirmation): ") ?: $senderEmail;

if (empty($senderEmail) || empty($senderPassword) || empty($receiverEmail)) {
    die("Error: SMTP credentials are required!\n");
}

echo "\nStep 2: Creating configuration...\n";
$config = new Config([
    'smtp_host' => $smtpHost,
    'smtp_port' => $smtpPort,
    'sender_email' => $senderEmail,
    'sender_password' => $senderPassword,
    'receiver_email' => $receiverEmail,
]);

// Test data
$testData = [
    'name' => 'Test User',
    'phone' => '9542154643',
    'email' => $testEmail,
    'city' => 'Siddipet',
    'state' => 'Telangana',
    'message' => 'This is a test message from the email testing script.'
];

echo "\nStep 3: Generating email templates...\n";

// Generate business notification email
$businessSubject = 'New Consultation Request - Evercy Water';
$businessHtmlBody = EvercyEmailTemplate::generateBusinessNotification(
    $testData['name'],
    $testData['phone'],
    $testData['email'],
    $testData['city'],
    $testData['state'],
    $testData['message']
);
$businessPlainBody = EvercyEmailTemplate::generateBusinessNotificationPlain(
    $testData['name'],
    $testData['phone'],
    $testData['email'],
    $testData['city'],
    $testData['state'],
    $testData['message']
);

// Generate sender confirmation email
$senderSubject = 'Thank You for Your Consultation Request - Evercy Water';
$senderHtmlBody = EvercyEmailTemplate::generateSenderConfirmation($testData['name']);
$senderPlainBody = EvercyEmailTemplate::generateSenderConfirmationPlain($testData['name']);

echo "\nStep 4: Sending emails...\n\n";

try {
    $emailNotifier = new EmailNotifier($config);
    
    // Send business notification
    echo "Sending business notification email to: $receiverEmail\n";
    $emailNotifier->queue(
        $businessSubject,
        $businessPlainBody,
        $businessHtmlBody
    );
    echo "✅ Business notification email sent successfully!\n\n";
    
    // Send sender confirmation
    echo "Sending confirmation email to: {$testData['email']}\n";
    $emailNotifier->queue(
        $senderSubject,
        $senderPlainBody,
        $senderHtmlBody,
        $testData['email']
    );
    echo "✅ Confirmation email sent successfully!\n\n";
    
    echo "=== Test Complete ===\n";
    echo "Please check both email inboxes:\n";
    echo "1. Business Email: $receiverEmail\n";
    echo "2. Test Email: {$testData['email']}\n";
    echo "\nDon't forget to check spam folders!\n";
    
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    echo "\nTroubleshooting:\n";
    echo "1. Check SMTP credentials\n";
    echo "2. Verify SMTP host and port\n";
    echo "3. For Gmail, ensure you're using an App Password\n";
    echo "4. Check firewall settings\n";
    echo "5. Review PHP error logs\n";
    exit(1);
}

