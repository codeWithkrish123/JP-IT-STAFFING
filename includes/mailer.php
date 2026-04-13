<?php
// JP IT Staffing - PHPMailer Configuration
require_once __DIR__ . '/../config.php';

// Import PHPMailer classes using Composer autoload
// If not using Composer, download PHPMailer from GitHub and include the files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Check if PHPMailer is available via Composer
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    // Fallback to manual PHPMailer include (if downloaded manually)
    if (file_exists(__DIR__ . '/../PHPMailer/src/PHPMailer.php')) {
        require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
        require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
        require_once __DIR__ . '/../PHPMailer/src/Exception.php';
    } else {
        // Create a simple mail function as fallback
        if (!function_exists('sendEmail')) {
            function sendEmail($to, $subject, $body, $fromEmail = null, $fromName = null) {
                $headers = "From: " . ($fromEmail ?? SMTP_FROM_EMAIL) . "\r\n";
                $headers .= "Reply-To: " . ($fromEmail ?? SMTP_FROM_EMAIL) . "\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                
                return mail($to, $subject, $body, $headers);
            }
        }
    }
}

class Mailer {
    private $mail;
    
    public function __construct() {
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            $this->mail = new PHPMailer(true);
            $this->configure();
        }
    }
    
    private function configure() {
        try {
            // Server settings
            $this->mail->isSMTP();
            $this->mail->Host       = SMTP_HOST;
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = SMTP_USERNAME;
            $this->mail->Password   = SMTP_PASSWORD;
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port       = SMTP_PORT;
            
            // Recipients
            $this->mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $this->mail->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            
            // Content
            $this->mail->isHTML(true);
            $this->mail->CharSet = 'UTF-8';
        } catch (Exception $e) {
            error_log("Mailer Configuration Error: " . $e->getMessage());
        }
    }
    
    public function sendContactNotification($contactData) {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return $this->sendFallbackContact($contactData);
        }
        
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress(SMTP_FROM_EMAIL);
            
            $this->mail->Subject = "New Contact Form Submission - {$contactData['name']}";
            
            $body = $this->getContactEmailTemplate($contactData);
            $this->mail->Body = $body;
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Contact Email Error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    public function sendApplicationNotification($applicationData, $jobData) {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return $this->sendFallbackApplication($applicationData, $jobData);
        }
        
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress(SMTP_FROM_EMAIL);
            
            $this->mail->Subject = "New Job Application - {$applicationData['full_name']} for {$jobData['title']}";
            
            $body = $this->getApplicationEmailTemplate($applicationData, $jobData);
            $this->mail->Body = $body;
            
            // Attach resume if exists
            if (!empty($applicationData['resume_path']) && file_exists(__DIR__ . '/../' . $applicationData['resume_path'])) {
                $this->mail->addAttachment(__DIR__ . '/../' . $applicationData['resume_path']);
            }
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Application Email Error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    public function sendApplicantConfirmation($applicationData, $jobData) {
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            return $this->sendFallbackConfirmation($applicationData, $jobData);
        }
        
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($applicationData['email']);
            
            $this->mail->Subject = "Application Confirmation - JP IT Staffing";
            
            $body = $this->getConfirmationEmailTemplate($applicationData, $jobData);
            $this->mail->Body = $body;
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Confirmation Email Error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    private function getContactEmailTemplate($data) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>New Contact Form Submission</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1E40AF; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .field { margin-bottom: 15px; }
                .label { font-weight: bold; color: #1E40AF; }
                .footer { background: #0A0F1E; color: white; padding: 20px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>New Contact Form Submission</h1>
                </div>
                <div class='content'>
                    <div class='field'>
                        <span class='label'>Name:</span> {$data['name']}
                    </div>
                    <div class='field'>
                        <span class='label'>Email:</span> {$data['email']}
                    </div>
                    <div class='field'>
                        <span class='label'>Phone:</span> {$data['phone']}
                    </div>
                    <div class='field'>
                        <span class='label'>Company:</span> {$data['company']}
                    </div>
                    <div class='field'>
                        <span class='label'>User Type:</span> {$data['user_type']}
                    </div>
                    <div class='field'>
                        <span class='label'>Message:</span><br>
                        " . nl2br($data['message']) . "
                    </div>
                    <div class='field'>
                        <span class='label'>Submitted:</span> " . date('Y-m-d H:i:s') . "
                    </div>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " JP IT Staffing. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getApplicationEmailTemplate($applicationData, $jobData) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>New Job Application</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1E40AF; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .field { margin-bottom: 15px; }
                .label { font-weight: bold; color: #1E40AF; }
                .job-info { background: #e3f2fd; padding: 15px; margin: 20px 0; border-left: 4px solid #1E40AF; }
                .footer { background: #0A0F1E; color: white; padding: 20px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>New Job Application</h1>
                </div>
                <div class='content'>
                    <div class='job-info'>
                        <h3>Job Details</h3>
                        <div class='field'>
                            <span class='label'>Position:</span> {$jobData['title']}
                        </div>
                        <div class='field'>
                            <span class='label'>Location:</span> {$jobData['location']}
                        </div>
                        <div class='field'>
                            <span class='label'>Type:</span> {$jobData['job_type']}
                        </div>
                    </div>
                    
                    <h3>Applicant Information</h3>
                    <div class='field'>
                        <span class='label'>Full Name:</span> {$applicationData['full_name']}
                    </div>
                    <div class='field'>
                        <span class='label'>Email:</span> {$applicationData['email']}
                    </div>
                    <div class='field'>
                        <span class='label'>Phone:</span> {$applicationData['phone']}
                    </div>
                    <div class='field'>
                        <span class='label'>LinkedIn:</span> {$applicationData['linkedin_url']}
                    </div>
                    <div class='field'>
                        <span class='label'>Current Location:</span> {$applicationData['current_location']}
                    </div>
                    <div class='field'>
                        <span class='label'>Desired Role:</span> {$applicationData['desired_role']}
                    </div>
                    <div class='field'>
                        <span class='label'>Experience:</span><br>
                        " . nl2br($applicationData['experience']) . "
                    </div>
                    <div class='field'>
                        <span class='label'>Applied:</span> " . date('Y-m-d H:i:s') . "
                    </div>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " JP IT Staffing. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getConfirmationEmailTemplate($applicationData, $jobData) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Application Confirmation</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1E40AF; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .job-info { background: #e3f2fd; padding: 15px; margin: 20px 0; border-left: 4px solid #1E40AF; }
                .footer { background: #0A0F1E; color: white; padding: 20px; text-align: center; font-size: 12px; }
                .btn { display: inline-block; padding: 12px 24px; background: #1E40AF; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Application Received!</h1>
                </div>
                <div class='content'>
                    <p>Dear {$applicationData['full_name']},</p>
                    
                    <p>Thank you for your interest in the <strong>{$jobData['title']}</strong> position at JP IT Staffing. We have successfully received your application and our team will review it shortly.</p>
                    
                    <div class='job-info'>
                        <h3>Position Details</h3>
                        <p><strong>Position:</strong> {$jobData['title']}</p>
                        <p><strong>Location:</strong> {$jobData['location']}</p>
                        <p><strong>Type:</strong> {$jobData['job_type']}</p>
                    </div>
                    
                    <p>What happens next?</p>
                    <ul>
                        <li>Our recruitment team will review your application</li>
                        <li>If your profile matches our requirements, we will contact you within 3-5 business days</li>
                        <li>We may schedule an initial phone screening or technical interview</li>
                    </ul>
                    
                    <p>In the meantime, feel free to browse more opportunities on our website or connect with us on LinkedIn.</p>
                    
                    <a href='" . SITE_URL . "' class='btn'>View More Jobs</a>
                    
                    <p>If you have any questions, please don't hesitate to contact us at <a href='mailto:" . SITE_EMAIL . "'>" . SITE_EMAIL . "</a> or call us at " . SITE_PHONE . ".</p>
                    
                    <p>Best regards,<br>The JP IT Staffing Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " JP IT Staffing. All rights reserved.</p>
                    <p>" . SITE_ADDRESS . "</p>
                </div>
            </div>
        </body>
        </html>";
    }
    
    // Fallback methods for when PHPMailer is not available
    private function sendFallbackContact($contactData) {
        $subject = "New Contact Form Submission - {$contactData['name']}";
        $message = "Name: {$contactData['name']}\n";
        $message .= "Email: {$contactData['email']}\n";
        $message .= "Phone: {$contactData['phone']}\n";
        $message .= "Company: {$contactData['company']}\n";
        $message .= "User Type: {$contactData['user_type']}\n";
        $message .= "Message:\n{$contactData['message']}\n";
        $message .= "Submitted: " . date('Y-m-d H:i:s');
        
        return mail(SMTP_FROM_EMAIL, $subject, $message, "From: " . SMTP_FROM_EMAIL);
    }
    
    private function sendFallbackApplication($applicationData, $jobData) {
        $subject = "New Job Application - {$applicationData['full_name']} for {$jobData['title']}";
        $message = "Job: {$jobData['title']}\n";
        $message .= "Location: {$jobData['location']}\n";
        $message .= "Type: {$jobData['job_type']}\n\n";
        $message .= "Applicant: {$applicationData['full_name']}\n";
        $message .= "Email: {$applicationData['email']}\n";
        $message .= "Phone: {$applicationData['phone']}\n";
        $message .= "LinkedIn: {$applicationData['linkedin_url']}\n";
        $message .= "Location: {$applicationData['current_location']}\n";
        $message .= "Desired Role: {$applicationData['desired_role']}\n";
        $message .= "Experience:\n{$applicationData['experience']}\n";
        $message .= "Applied: " . date('Y-m-d H:i:s');
        
        return mail(SMTP_FROM_EMAIL, $subject, $message, "From: " . SMTP_FROM_EMAIL);
    }
    
    private function sendFallbackConfirmation($applicationData, $jobData) {
        $subject = "Application Confirmation - JP IT Staffing";
        $message = "Dear {$applicationData['full_name']},\n\n";
        $message .= "Thank you for applying for the {$jobData['title']} position. ";
        $message .= "We have received your application and will review it shortly.\n\n";
        $message .= "Position: {$jobData['title']}\n";
        $message .= "Location: {$jobData['location']}\n";
        $message .= "Type: {$jobData['job_type']}\n\n";
        $message .= "We will contact you within 3-5 business days if your profile matches our requirements.\n\n";
        $message .= "Best regards,\nThe JP IT Staffing Team\n";
        $message .= SITE_EMAIL . "\n" . SITE_PHONE;
        
        return mail($applicationData['email'], $subject, $message, "From: " . SMTP_FROM_EMAIL);
    }
}
?>
