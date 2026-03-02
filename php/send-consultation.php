<?php

declare(strict_types=1);

// Try to load Composer autoloader if available
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
} else {
    // Fallback: require files directly
    require_once __DIR__ . '/Config.php';
    require_once __DIR__ . '/EmailNotifier.php';
}

require_once __DIR__ . '/email-templates.php';

use Lns\Config;
use Lns\EmailNotifier;

header('Content-Type: application/json');

// Enable CORS if needed
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get form data
    $formData = $_POST['form_fields'] ?? [];
    
    $name = htmlspecialchars($formData['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars($formData['phone'] ?? '', ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($formData['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $city = htmlspecialchars($formData['city'] ?? '', ENT_QUOTES, 'UTF-8');
    $state = htmlspecialchars($formData['state'] ?? '', ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($formData['message'] ?? '', ENT_QUOTES, 'UTF-8');

    // Validate required fields
    if (empty($name) || empty($phone) || empty($email) || empty($city) || empty($state)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid email address']);
        exit;
    }

    // Create configuration
    // Uses environment variables if set, otherwise uses defaults from Config.php
    $config = new Config([
        'smtp_host' => getenv('SMTP_HOST') ?: 'smtp.gmail.com',
        'smtp_port' => (int)(getenv('SMTP_PORT') ?: '587'),
        'sender_email' => getenv('SENDER_EMAIL') ?: 'likhithballa4537@gmail.com',
        'sender_password' => getenv('SENDER_PASSWORD') ?: 'rdqm wiug ytlf pnid',
        'receiver_email' => getenv('RECEIVER_EMAIL') ?: 'rohithmundrathi@gmail.com',
    ]);

    // Create email subject
    $subject = 'New Consultation Request - Evercy Water';

    // Generate Evercy-themed business notification email
    $businessHtmlBody = EvercyEmailTemplate::generateBusinessNotification(
        $name,
        $phone,
        $email,
        $city,
        $state,
        $message
    );
    
    $businessPlainBody = EvercyEmailTemplate::generateBusinessNotificationPlain(
        $name,
        $phone,
        $email,
        $city,
        $state,
        $message
    );

    // Prepare confirmation email templates (do this before sending to save time)
    $senderSubject = 'Thank You for Your Consultation Request - Evercy Water';
    $senderHtmlBody = EvercyEmailTemplate::generateSenderConfirmation($name);
    $senderPlainBody = EvercyEmailTemplate::generateSenderConfirmationPlain($name);
    
    // Initialize EmailNotifier
    $emailNotifier = new EmailNotifier($config);
    
    // Send notification email to business (receiver) - most important, send first
    try {
        $emailNotifier->queue($subject, $businessPlainBody, $businessHtmlBody);
    } catch (Exception $e) {
        // Log error but don't fail the request
        error_log('Business notification email failed: ' . $e->getMessage());
    }
    
    // Return success immediately to user (don't wait for confirmation email)
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your consultation request! We will get back to you soon.'
    ]);
    
    // Close connection to client so they don't wait
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        // For non-FastCGI servers, flush output
        if (ob_get_level() > 0) {
            ob_end_flush();
        }
        flush();
    }
    
    // Send confirmation email in background (after response sent to user)
    try {
        $emailNotifier->queue(
            $senderSubject,
            $senderPlainBody,
            $senderHtmlBody,
            $email, // Send to the form submitter
            null,   // Use default sender email from config
            null    // Use default sender password from config
        );
    } catch (Exception $e) {
        // Log error but don't affect user experience
        error_log('Confirmation email failed: ' . $e->getMessage());
    }
    
    // Exit to prevent any further output
    exit;

} catch (Exception $e) {
    // Log error
    error_log('Email sending error: ' . $e->getMessage());
    
    // Error response
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, there was an error sending your request. Please try again later.'
    ]);
}

