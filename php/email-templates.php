<?php

declare(strict_types=1);

/**
 * Email template generator for Evercy Water consultation confirmations
 */
class EvercyEmailTemplate
{
    /**
     * Get logo as base64 data URI for email embedding
     * Uses PNG format for better email client compatibility
     */
    private static function getLogoBase64(): string
    {
        // Try PNG first (better email support)
        $pngPath = __DIR__ . '/../public/Logo.png';
        
        if (file_exists($pngPath)) {
            $logoData = file_get_contents($pngPath);
            if ($logoData !== false) {
                $base64 = base64_encode($logoData);
                return 'data:image/png;base64,' . $base64;
            }
        }
        
        // Fallback to ICO if PNG not available
        $icoPath = __DIR__ . '/../public/Logo.ico';
        if (file_exists($icoPath)) {
            $logoData = file_get_contents($icoPath);
            if ($logoData !== false) {
                $base64 = base64_encode($logoData);
                return 'data:image/x-icon;base64,' . $base64;
            }
        }
        
        // If file can't be read, return empty (logo won't show but email will still work)
        return '';
    }
    
    /**
     * Generate logo HTML for email header
     * Uses base64 embedding for maximum compatibility
     */
    private static function generateLogoHtml(): string
    {
        $logoSrc = self::getLogoBase64();
        
        // If logo data is available, show it
        if (!empty($logoSrc)) {
            return '
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                <tr>
                    <td align="center" style="padding-bottom: 20px;">
                        <img src="' . htmlspecialchars($logoSrc, ENT_QUOTES, 'UTF-8') . '" alt="Evercy Water Logo" width="80" height="80" style="display: block; border: 0; outline: none; text-decoration: none; max-width: 80px; height: auto; width: 80px;" />
                    </td>
                </tr>
            </table>';
        }
        
        // Fallback: Just show text if logo can't be loaded
        return '';
    }
    
    /**
     * Generate comprehensive footer for emails
     */
    private static function generateFooter(): string
    {
        return '
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #0a0a0a; padding: 40px 30px; border-top: 1px solid #333333;">
                            <!-- Contact Information -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="padding-bottom: 25px; border-bottom: 1px solid #333333;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="padding-bottom: 15px;">
                                                    <p style="margin: 0 0 8px 0; font-size: 13px; font-weight: 600; color: #ffffff; text-transform: uppercase; letter-spacing: 0.1em;">
                                                        Contact Us
                                                    </p>
                                                    <p style="margin: 0 0 5px 0; font-size: 13px; color: #cccccc; line-height: 1.6;">
                                                        <strong style="color: #ffffff;">Phone:</strong> <a href="tel:9542154643" style="color: #cccccc; text-decoration: none;">9542154643</a> / <a href="tel:7416184643" style="color: #cccccc; text-decoration: none;">7416184643</a>
                                                    </p>
                                                    <p style="margin: 0 0 5px 0; font-size: 13px; color: #cccccc; line-height: 1.6;">
                                                        <strong style="color: #ffffff;">Address:</strong> Siddipet Rangandhampally X Road Towards Hyd Bypass
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 25px 0; border-bottom: 1px solid #333333;">
                                        <p style="margin: 0 0 15px 0; font-size: 12px; line-height: 1.8; color: #cccccc; text-align: left;">
                                            Evercy Water is Telangana\'s trusted premium water brand, delivering next-generation purified, mineral-rich hydration for a healthier lifestyle. Powered by advanced multi-stage filtration, smart purification technologies, and precision mineral balancing, we ensure exceptional purity and taste in every drop. Our mission is to set new standards in water quality while championing sustainability through eco-friendly processes and responsible sourcing. Experience the future of hydration—where innovation, trust, and purity flow together with Evercy Water.
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 20px 0; border-bottom: 1px solid #333333;">
                                        <p style="margin: 0 0 8px 0; font-size: 13px; font-weight: 600; color: #ffffff; text-transform: uppercase; letter-spacing: 0.1em;">
                                            Opening Hours
                                        </p>
                                        <p style="margin: 0; font-size: 13px; color: #cccccc; line-height: 1.6;">
                                            Monday - Saturday: 9:00 AM - 6:00 PM
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 20px; text-align: center;">
                                        <p style="margin: 0 0 10px 0; font-size: 11px; color: #666666;">
                                            Copyright © ' . date('Y') . ' Evercy | All Rights Reserved
                                        </p>
                                        <p style="margin: 0; font-size: 10px; color: #555555;">
                                            Powered by: <strong style="color: #666666;">DATA BRIEFS Technologies Services</strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>';
    }
    /**
     * Generate confirmation email HTML for the sender
     */
    public static function generateSenderConfirmation(string $name): string
    {
        return '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Evercy Water</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td {font-family: Arial, sans-serif !important;}
    </style>
    <![endif]-->
</head>
<body style="margin: 0; padding: 0; background-color: #050505; font-family: Arial, sans-serif;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #050505;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <!-- Main Container -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; margin: 0 auto; background-color: #050505;">
                    
                    <!-- Header with Logo -->
                    <tr>
                        <td style="background-color: #0a0a0a; padding: 50px 30px; text-align: center; border-bottom: 2px solid #1a1a1a;">
                            ' . self::generateLogoHtml() . '
                            <h1 style="margin: 0; font-size: 36px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: #ffffff; text-align: center;">
                                EVERCY
                            </h1>
                            <p style="margin: 10px 0 0 0; font-size: 15px; letter-spacing: 0.25em; color: #cccccc; text-transform: uppercase;">
                                Every Drop Counts
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 50px 30px; background-color: #050505;">
                            <!-- Greeting -->
                            <h2 style="margin: 0 0 25px 0; font-size: 28px; font-weight: 600; color: #ffffff; letter-spacing: 0.05em; line-height: 1.3;">
                                Thank You, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '!
                            </h2>
                            
                            <!-- Success Message Box -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 30px; background-color: #0f2e0f; border-left: 4px solid #4caf50; padding: 20px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0; font-size: 16px; line-height: 1.7; color: #ffffff;">
                                            ✅ We\'ve received your consultation request and are excited to help you discover the perfect hydration solution for your needs.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Message -->
                            <p style="margin: 0 0 25px 0; font-size: 16px; line-height: 1.8; color: #e0e0e0;">
                                Our team will review your request and get back to you within <strong style="color: #ffffff;">24-48 hours</strong>. We\'re committed to providing you with exceptional service and customized water solutions.
                            </p>
                            
                            <!-- Highlight Box -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: 35px 0; background-color: #0a0a0a; border: 1px solid #333333; padding: 30px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 15px 0; font-size: 15px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: #ffffff; border-bottom: 1px solid #333333; padding-bottom: 10px;">
                                            📋 What Happens Next?
                                        </p>
                                        <ul style="margin: 0; padding-left: 25px; color: #e0e0e0; font-size: 15px; line-height: 2;">
                                            <li style="margin-bottom: 12px; padding-left: 5px;">Our team will review your consultation request</li>
                                            <li style="margin-bottom: 12px; padding-left: 5px;">We\'ll contact you to discuss your specific needs</li>
                                            <li style="margin-bottom: 0; padding-left: 5px;">We\'ll provide customized solutions tailored to your business</li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Contact Info Card -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: 30px 0; background-color: #0a0a0a; border: 1px solid #333333; padding: 25px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 15px 0; font-size: 14px; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; color: #ffffff; border-bottom: 1px solid #333333; padding-bottom: 10px;">
                                            📞 Need Immediate Assistance?
                                        </p>
                                        <p style="margin: 0 0 10px 0; font-size: 15px; line-height: 1.8; color: #e0e0e0;">
                                            <strong style="color: #ffffff;">Phone:</strong> <a href="tel:9542154643" style="color: #4caf50; text-decoration: none; font-weight: 600;">9542154643</a> / <a href="tel:7416184643" style="color: #4caf50; text-decoration: none; font-weight: 600;">7416184643</a>
                                        </p>
                                        <p style="margin: 0; font-size: 15px; line-height: 1.8; color: #e0e0e0;">
                                            <strong style="color: #ffffff;">Instagram:</strong> <a href="https://www.instagram.com/evercy_sdpt?igsh=MW5uMWI1amdkNWp2MQ==" style="color: #4caf50; text-decoration: none; font-weight: 600;">@evercy_sdpt</a>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    ' . self::generateFooter() . '
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    /**
     * Generate plain text version for sender confirmation
     */
    public static function generateSenderConfirmationPlain(string $name): string
    {
        return "EVERCY - Every Drop Counts

Thank You, $name!

We've received your consultation request and are excited to help you discover the perfect hydration solution for your needs.

Our team will review your request and get back to you within 24-48 hours. We're committed to providing you with exceptional service and customized water solutions.

What Happens Next?
- Our team will review your consultation request
- We'll contact you to discuss your specific needs
- We'll provide customized solutions tailored to your business

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

CONTACT US
Phone: 9542154643 / 7416184643
Address: Siddipet Rangandhampally X Road Towards Hyd Bypass

ABOUT EVERCY WATER
Evercy Water is Telangana's trusted premium water brand, delivering next-generation purified, mineral-rich hydration for a healthier lifestyle. Powered by advanced multi-stage filtration, smart purification technologies, and precision mineral balancing, we ensure exceptional purity and taste in every drop. Our mission is to set new standards in water quality while championing sustainability through eco-friendly processes and responsible sourcing. Experience the future of hydration—where innovation, trust, and purity flow together with Evercy Water.

OPENING HOURS
Monday - Saturday: 9:00 AM - 6:00 PM

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Copyright © " . date('Y') . " Evercy | All Rights Reserved
Powered by: DATA BRIEFS Technologies Services";
    }

    /**
     * Generate notification email HTML for the business (receiver)
     */
    public static function generateBusinessNotification(
        string $name,
        string $phone,
        string $email,
        string $city,
        string $state,
        string $message
    ): string {
        $messageDisplay = !empty($message) ? htmlspecialchars($message, ENT_QUOTES, 'UTF-8') : 'No message provided';
        
        return '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Consultation Request - Evercy Water</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td {font-family: Arial, sans-serif !important;}
    </style>
    <![endif]-->
</head>
<body style="margin: 0; padding: 0; background-color: #050505; font-family: Arial, sans-serif;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #050505;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <!-- Main Container -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width: 600px; margin: 0 auto; background-color: #050505;">
                    
                    <!-- Header with Logo -->
                    <tr>
                        <td style="background-color: #0a0a0a; padding: 50px 30px; text-align: center; border-bottom: 2px solid #1a1a1a;">
                            ' . self::generateLogoHtml() . '
                            <h1 style="margin: 0; font-size: 36px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: #ffffff; text-align: center;">
                                EVERCY
                            </h1>
                            <p style="margin: 10px 0 0 0; font-size: 15px; letter-spacing: 0.25em; color: #cccccc; text-transform: uppercase;">
                                Every Drop Counts
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Alert Banner -->
                    <tr>
                        <td style="background-color: #1a4d1a; border-left: 5px solid #4caf50; padding: 25px 30px;">
                            <p style="margin: 0; font-size: 18px; font-weight: 700; color: #ffffff; letter-spacing: 0.08em; text-transform: uppercase;">
                                🔔 NEW CONSULTATION REQUEST
                            </p>
                            <p style="margin: 8px 0 0 0; font-size: 13px; color: #a5d6a7; letter-spacing: 0.05em;">
                                Action Required - Review and Respond
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Main Content -->
                    <tr>
                        <td style="padding: 50px 30px; background-color: #050505;">
                            <!-- Title -->
                            <h2 style="margin: 0 0 35px 0; font-size: 28px; font-weight: 600; color: #ffffff; letter-spacing: 0.05em; line-height: 1.3; border-bottom: 2px solid #333333; padding-bottom: 15px;">
                                Consultation Request Details
                            </h2>
                            
                            <!-- Contact Information Card -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 30px; background-color: #0a0a0a; border: 2px solid #333333;">
                                <tr>
                                    <td style="padding: 30px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="padding-bottom: 20px; border-bottom: 1px solid #333333;">
                                                    <p style="margin: 0 0 8px 0; font-size: 11px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999999;">
                                                        👤 Name
                                                    </p>
                                                    <p style="margin: 0; font-size: 18px; color: #ffffff; font-weight: 600; line-height: 1.4;">
                                                        ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 20px 0; border-bottom: 1px solid #333333;">
                                                    <p style="margin: 0 0 8px 0; font-size: 11px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999999;">
                                                        📞 Phone
                                                    </p>
                                                    <p style="margin: 0; font-size: 17px; color: #4caf50; font-weight: 500;">
                                                        <a href="tel:' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '" style="color: #4caf50; text-decoration: none; font-weight: 600;">' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '</a>
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 20px 0; border-bottom: 1px solid #333333;">
                                                    <p style="margin: 0 0 8px 0; font-size: 11px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999999;">
                                                        ✉️ Email
                                                    </p>
                                                    <p style="margin: 0; font-size: 17px; color: #4caf50; font-weight: 500;">
                                                        <a href="mailto:' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '" style="color: #4caf50; text-decoration: none; font-weight: 600;">' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</a>
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 20px 0; border-bottom: 1px solid #333333;">
                                                    <p style="margin: 0 0 8px 0; font-size: 11px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999999;">
                                                        📍 Location
                                                    </p>
                                                    <p style="margin: 0; font-size: 17px; color: #ffffff; font-weight: 500;">
                                                        ' . htmlspecialchars($city, ENT_QUOTES, 'UTF-8') . ', ' . htmlspecialchars($state, ENT_QUOTES, 'UTF-8') . '
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-top: 20px;">
                                                    <p style="margin: 0 0 8px 0; font-size: 11px; font-weight: 600; letter-spacing: 0.15em; text-transform: uppercase; color: #999999;">
                                                        💬 Message
                                                    </p>
                                                    <p style="margin: 0; font-size: 16px; line-height: 1.8; color: #e0e0e0; padding: 15px; background-color: #050505; border: 1px solid #333333;">
                                                        ' . nl2br($messageDisplay) . '
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Action Box -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: 35px 0; background-color: #0f2e0f; border-left: 5px solid #4caf50; padding: 30px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 15px 0; font-size: 15px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: #ffffff; border-bottom: 1px solid #2d5a2d; padding-bottom: 12px;">
                                            ⚡ Quick Actions
                                        </p>
                                        <ul style="margin: 0; padding-left: 25px; color: #e0e0e0; font-size: 15px; line-height: 2.2;">
                                            <li style="margin-bottom: 12px; padding-left: 5px;">Reply to this email or contact the customer directly</li>
                                            <li style="margin-bottom: 12px; padding-left: 5px;">Review their requirements and prepare a customized solution</li>
                                            <li style="margin-bottom: 0; padding-left: 5px;">Follow up within 24-48 hours as promised</li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Timestamp -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="text-align: center; padding-top: 20px; border-top: 1px solid #333333;">
                                        <p style="margin: 0; font-size: 12px; color: #999999; font-style: italic;">
                                            📅 Received on ' . date('F j, Y \a\t g:i A') . '
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    ' . self::generateFooter() . '
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }

    /**
     * Generate plain text version for business notification
     */
    public static function generateBusinessNotificationPlain(
        string $name,
        string $phone,
        string $email,
        string $city,
        string $state,
        string $message
    ): string {
        $messageDisplay = !empty($message) ? $message : 'No message provided';
        
        return "EVERCY - Every Drop Counts

🔔 NEW CONSULTATION REQUEST

Consultation Request Details
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Name: $name
Phone: $phone
Email: $email
Location: $city, $state
Message: $messageDisplay

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

⚡ Quick Actions:
• Reply to this email or contact the customer directly
• Review their requirements and prepare a customized solution
• Follow up within 24-48 hours as promised

Received on " . date('F j, Y \a\t g:i A') . "

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

CONTACT US
Phone: 9542154643 / 7416184643
Address: Siddipet Rangandhampally X Road Towards Hyd Bypass

ABOUT EVERCY WATER
Evercy Water is Telangana's trusted premium water brand, delivering next-generation purified, mineral-rich hydration for a healthier lifestyle. Powered by advanced multi-stage filtration, smart purification technologies, and precision mineral balancing, we ensure exceptional purity and taste in every drop. Our mission is to set new standards in water quality while championing sustainability through eco-friendly processes and responsible sourcing. Experience the future of hydration—where innovation, trust, and purity flow together with Evercy Water.

OPENING HOURS
Monday - Saturday: 9:00 AM - 6:00 PM

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Copyright © " . date('Y') . " Evercy | All Rights Reserved
Powered by: DATA BRIEFS Technologies Services";
    }
}

