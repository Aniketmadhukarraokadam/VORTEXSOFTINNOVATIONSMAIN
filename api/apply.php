<?php
/**
 * API Endpoint: Job Application Submission
 * POST /api/apply.php
 * Saves to MySQL job_applications table + sends email to HR
 */

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(false, 'Method not allowed.', [], 405);
}

$ip = get_client_ip();

// Honeypot anti-spam check (silent drop for bots)
if (!empty($_POST['website_hp'])) {
    json_response(true, 'Application submitted successfully!', ['application_id' => 0], 200);
}

// Rate limiting check
if (!check_rate_limit('apply_' . md5($ip), 50, 3600)) {
    json_response(false, 'Too many applications submitted from your network. Please wait a short while before trying again.', [], 429);
}

// Collect + sanitize inputs
$job_id           = (int)($_POST['job_id'] ?? 0);
$job_title        = sanitize($_POST['job_title']        ?? '');
$department       = sanitize($_POST['department']       ?? '');
$applicant_name   = sanitize($_POST['applicant_name']   ?? $_POST['name'] ?? '');
$email            = sanitize_email($_POST['email']      ?? '');
$phone            = sanitize($_POST['phone']            ?? '');
$current_location = sanitize($_POST['current_location'] ?? $_POST['location'] ?? '');
$preferred_location = sanitize($_POST['preferred_location'] ?? '');
$age_raw          = trim($_POST['age'] ?? '');
$age              = (is_numeric($age_raw) && (int)$age_raw > 0) ? (int)$age_raw : null;
$heard_about      = sanitize($_POST['heard_about']      ?? $_POST['where_did_you_hear'] ?? $_POST['hear_about_us'] ?? '');
$experience       = sanitize($_POST['experience_years'] ?? '');
$current_company  = sanitize($_POST['current_company']  ?? '');
$notice_period    = sanitize($_POST['notice_period']    ?? '');
$expected_ctc     = sanitize($_POST['expected_ctc']     ?? '');
$cover_letter     = sanitize($_POST['cover_letter']     ?? '');
$linkedin_url     = sanitize($_POST['linkedin_url']     ?? '');
$portfolio_url    = sanitize($_POST['portfolio_url']    ?? '');
$consent_given    = !empty($_POST['consent']) || !empty($_POST['consent_given']);

// Default fallback for job title and department
if (empty($job_title)) {
    $job_title = 'General Application';
}
if (empty($department)) {
    $department = 'General';
}

// Validate required fields
if (empty($applicant_name) || mb_strlen($applicant_name) < 2) {
    json_response(false, 'Please enter your full legal name (at least 2 characters).', [], 422);
}
if (!is_valid_email($email)) {
    json_response(false, 'Please enter a valid email address.', [], 422);
}
if (empty($phone) || !is_valid_phone($phone)) {
    json_response(false, 'Please enter a valid contact phone number (at least 7 digits).', [], 422);
}
if (empty($current_location) || mb_strlen($current_location) < 2) {
    json_response(false, 'Please enter your current location / city (at least 2 characters).', [], 422);
}
if ($age === null || $age < 18 || $age > 85) {
    json_response(false, 'Please enter a valid age (must be between 18 and 85).', [], 422);
}
if (empty($heard_about)) {
    json_response(false, 'Please select or provide where you heard about us.', [], 422);
}
if (!$consent_given) {
    json_response(false, 'You must consent to data processing for recruitment purposes to submit your application.', [], 422);
}

// Handle file upload (resume)
$resume_filename = null;
$resume_path     = null;

if (!empty($_FILES['resume']) && is_array($_FILES['resume']) && ($_FILES['resume']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['resume'];

    // Check PHP upload error flags
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || ($file['size'] ?? 0) > 5 * 1024 * 1024) {
        json_response(false, 'Resume file size exceeds the 5MB limit. Please upload a smaller document.', [], 400);
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        json_response(false, 'File upload error occurred (Error code ' . (int)$file['error'] . '). Please try again.', [], 400);
    }

    $allowed_exts = ['pdf', 'doc', 'docx'];
    $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_exts, true)) {
        json_response(false, 'Resume must be a PDF, DOC, or DOCX file.', [], 400);
    }

    // MIME type verification with PHP Fileinfo
    $detected_mime = '';
    if (function_exists('finfo_open')) {
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detected_mime = (string)@finfo_file($finfo, $file['tmp_name']);
            @finfo_close($finfo);
        }
    } elseif (function_exists('mime_content_type')) {
        $detected_mime = (string)@mime_content_type($file['tmp_name']);
    }

    $allowed_mimes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/octet-stream',
        'application/zip',
        'application/x-zip-compressed'
    ];
    if (!empty($detected_mime) && !in_array($detected_mime, $allowed_mimes, true)) {
        json_response(false, 'Invalid file type detected (' . htmlspecialchars($detected_mime) . '). Please ensure your resume is an authentic PDF, DOC, or DOCX file.', [], 400);
    }

    // Magic-byte signature verification
    $fh = @fopen($file['tmp_name'], 'rb');
    if ($fh) {
        $header = (string)fread($fh, 8);
        fclose($fh);
        $isValidSignature = false;
        if ($ext === 'pdf' && strpos($header, '%PDF-') === 0) {
            $isValidSignature = true;
        } elseif ($ext === 'docx' && strpos($header, "PK\x03\x04") === 0) {
            $isValidSignature = true;
        } elseif ($ext === 'doc' && strpos($header, "\xD0\xCF\x11\xE0") === 0) {
            $isValidSignature = true;
        }
        if (!$isValidSignature) {
            json_response(false, 'The uploaded file signature does not match authentic PDF, DOC, or DOCX format.', [], 400);
        }
    }

    // Create uploads directory and enforce access protection
    $upload_dir = UPLOADS_PATH . '/resumes/';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0755, true);
    }
    
    // Maintain protected .htaccess forbidding direct script execution and direct HTTP access
    $htaccess_content = "# Protected Resume Storage - Vortexsoft Innovations\nOptions -Indexes\n<FilesMatch \"\.(php|phtml|php3|php4|php5|php7|php8|phps|cgi|pl|exe|sh|py|jsp|asp|aspx)$\">\n    Order Deny,Allow\n    Deny from all\n</FilesMatch>\n<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n";
    @file_put_contents($upload_dir . '.htaccess', $htaccess_content);

    // Randomized, collision-safe filename
    $safe_name       = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
    $random_token    = bin2hex(random_bytes(8));
    $resume_filename = 'resume_' . date('Ymd_His') . '_' . $random_token . '_' . substr($safe_name, 0, 30) . '.' . $ext;
    $dest            = $upload_dir . $resume_filename;

    if (!@move_uploaded_file($file['tmp_name'], $dest)) {
        error_log("Resume upload move failed for {$file['name']} to {$dest}");
        json_response(false, 'Failed to save uploaded resume file. Please try submitting again or email hr@vortexsoftinnovations.com directly.', [], 500);
    }
    $resume_path = 'uploads/resumes/' . $resume_filename;
}

// Experience conversion
$exp_val = ($experience !== '' && is_numeric($experience)) ? (float)$experience : null;

// Database Connection & Persistence
$db = getDB();
if (!$db) {
    error_log('Apply form error: Database connection is unavailable.');
    json_response(false, 'Database service is temporarily unavailable. Please try again in a few moments or email your resume directly to hr@vortexsoftinnovations.com.', [], 503);
}

$inserted_id = 0;
try {
    $stmt = $db->prepare("INSERT INTO job_applications
        (job_title, department, applicant_name, email, phone, current_location, preferred_location,
         age, heard_about, experience_years, current_company, notice_period, expected_ctc,
         resume_filename, resume_path, cover_letter, linkedin_url, portfolio_url,
         ip_address, status, consent_given, consent_timestamp, created_at)
        VALUES
        (:job_title, :dept, :name, :email, :phone, :location, :pref_location,
         :age, :heard, :exp, :curr_co, :notice, :ctc,
         :rf, :rp, :cover, :linkedin, :portfolio,
         :ip, 'new', 1, NOW(), NOW())");
    $stmt->execute([
        ':job_title'     => $job_title,
        ':dept'          => $department,
        ':name'          => $applicant_name,
        ':email'         => $email,
        ':phone'         => $phone,
        ':location'      => $current_location,
        ':pref_location' => $preferred_location,
        ':age'           => $age,
        ':heard'         => $heard_about,
        ':exp'           => $exp_val,
        ':curr_co'       => $current_company,
        ':notice'        => $notice_period,
        ':ctc'           => $expected_ctc,
        ':rf'            => $resume_filename,
        ':rp'            => $resume_path,
        ':cover'         => $cover_letter,
        ':linkedin'      => $linkedin_url,
        ':portfolio'     => $portfolio_url,
        ':ip'            => $ip,
    ]);
    $inserted_id = (int)$db->lastInsertId();
} catch (PDOException $e) {
    error_log('Apply form primary DB error: ' . $e->getMessage());
    // Auto-migrate on the fly if columns are missing
    try {
        @$db->exec("ALTER TABLE `job_applications` ADD COLUMN `preferred_location` VARCHAR(120) DEFAULT NULL");
        @$db->exec("ALTER TABLE `job_applications` ADD COLUMN `age` INT UNSIGNED DEFAULT NULL");
        @$db->exec("ALTER TABLE `job_applications` ADD COLUMN `heard_about` VARCHAR(150) DEFAULT NULL");
        @$db->exec("ALTER TABLE `job_applications` ADD COLUMN `consent_given` TINYINT(1) NOT NULL DEFAULT 1");
        @$db->exec("ALTER TABLE `job_applications` ADD COLUMN `consent_timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP");

        $stmtRetry = $db->prepare("INSERT INTO job_applications
            (job_title, department, applicant_name, email, phone, current_location, preferred_location,
             age, heard_about, experience_years, current_company, notice_period, expected_ctc,
             resume_filename, resume_path, cover_letter, linkedin_url, portfolio_url,
             ip_address, status, consent_given, consent_timestamp, created_at)
            VALUES
            (:job_title, :dept, :name, :email, :phone, :location, :pref_location,
             :age, :heard, :exp, :curr_co, :notice, :ctc,
             :rf, :rp, :cover, :linkedin, :portfolio,
             :ip, 'new', 1, NOW(), NOW())");
        $stmtRetry->execute([
            ':job_title'     => $job_title,
            ':dept'          => $department,
            ':name'          => $applicant_name,
            ':email'         => $email,
            ':phone'         => $phone,
            ':location'      => $current_location,
            ':pref_location' => $preferred_location,
            ':age'           => $age,
            ':heard'         => $heard_about,
            ':exp'           => $exp_val,
            ':curr_co'       => $current_company,
            ':notice'        => $notice_period,
            ':ctc'           => $expected_ctc,
            ':rf'            => $resume_filename,
            ':rp'            => $resume_path,
            ':cover'         => $cover_letter,
            ':linkedin'      => $linkedin_url,
            ':portfolio'     => $portfolio_url,
            ':ip'            => $ip,
        ]);
        $inserted_id = (int)$db->lastInsertId();
    } catch (PDOException $eRetry) {
        // Fallback to legacy insert without new columns
        try {
            $stmtFallback = $db->prepare("INSERT INTO job_applications
                (job_title, department, applicant_name, email, phone, current_location,
                 experience_years, current_company, notice_period, expected_ctc,
                 resume_filename, resume_path, cover_letter, linkedin_url, portfolio_url,
                 ip_address, status, created_at)
                VALUES
                (:job_title, :dept, :name, :email, :phone, :location,
                 :exp, :curr_co, :notice, :ctc,
                 :rf, :rp, :cover, :linkedin, :portfolio,
                 :ip, 'new', NOW())");
            $stmtFallback->execute([
                ':job_title' => $job_title,
                ':dept'      => $department,
                ':name'      => $applicant_name,
                ':email'     => $email,
                ':phone'     => $phone,
                ':location'  => $current_location,
                ':exp'       => $exp_val,
                ':curr_co'   => $current_company,
                ':notice'    => $notice_period,
                ':ctc'       => $expected_ctc,
                ':rf'        => $resume_filename,
                ':rp'        => $resume_path,
                ':cover'     => $cover_letter,
                ':linkedin'  => $linkedin_url,
                ':portfolio' => $portfolio_url,
                ':ip'        => $ip,
            ]);
            $inserted_id = (int)$db->lastInsertId();
        } catch (PDOException $e2) {
            error_log('Apply form fallback DB error: ' . $e2->getMessage());
            json_response(false, 'Unable to store your application at this time. Please try submitting again or email hr@vortexsoftinnovations.com.', [], 500);
        }
    }
}

if ($inserted_id === 0) {
    error_log('Apply form error: Record was not saved, inserted_id is 0.');
    json_response(false, 'Could not save your application to our database. Please try submitting again or email hr@vortexsoftinnovations.com directly.', [], 500);
}

// Check if the targeted job opening is marked as Hiring for Client
$is_client_hiring = false;
try {
    if ($job_id > 0) {
        $jStmt = $db->prepare("SELECT is_client_hiring FROM jobs WHERE id = :id LIMIT 1");
        $jStmt->execute([':id' => $job_id]);
        $is_client_hiring = ((int)$jStmt->fetchColumn() === 1);
    } elseif (!empty($job_title) && $job_title !== 'General Application') {
        $jStmt = $db->prepare("SELECT is_client_hiring FROM jobs WHERE title = :t LIMIT 1");
        $jStmt->execute([':t' => $job_title]);
        $is_client_hiring = ((int)$jStmt->fetchColumn() === 1);
    }
} catch (Throwable $ignore) {
    $is_client_hiring = false;
}

// Notifications wrapped in try-catch so mail delivery issues never abort application confirmation
try {
    // Send HR notification
    $email_data = [
        'job_title'          => $job_title,
        'department'         => $department,
        'applicant_name'     => $applicant_name,
        'email'              => $email,
        'phone'              => $phone,
        'current_location'   => $current_location,
        'preferred_location' => $preferred_location,
        'age'                => $age,
        'heard_about'        => $heard_about,
        'experience_years'   => $experience,
        'current_company'    => $current_company,
        'notice_period'      => $notice_period,
        'expected_ctc'       => $expected_ctc,
        'linkedin_url'       => $linkedin_url,
        'resume_filename'    => $resume_filename,
        'resume_path'        => $resume_path,
        'cover_letter'       => $cover_letter,
        'application_id'     => $inserted_id,
        'is_client_hiring'   => $is_client_hiring,
    ];
    send_application_notification($email_data);

    $intro_html = $is_client_hiring
        ? "<p>Thank you for applying for the position of <strong>" . htmlspecialchars($job_title) . "</strong> through <strong>Vortexsoft Innovations Private Limited</strong>. We have successfully received your application and resume.</p>"
        : "<p>Thank you for your interest in joining <strong>Vortexsoft Innovations Private Limited</strong>. We have successfully received your application for the position of <strong>" . htmlspecialchars($job_title) . "</strong>.</p>";

    $next_steps_html = $is_client_hiring
        ? "<p>Our Talent Acquisition team is currently reviewing your credentials against the role requirements. <strong>We will soon submit your profile to our client and get back to you</strong> with feedback and further updates on the interview process.</p>"
        : "<p>Our Talent Acquisition and Technical Evaluation team will review your credentials against the role profile. If your profile matches our requirements, our HR team will reach out within <strong>48 business hours</strong> to schedule an initial discussion.</p>";

    // Anti-Spam & Clean Candidate Confirmation Template
    $body = "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
      <meta charset='UTF-8'>
      <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 24px; color: #1e293b; }
        .wrapper { max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 18px rgba(0,0,0,0.06); }
        .header { background: linear-gradient(135deg, #1C2280 0%, #10144f 100%); padding: 32px 30px; text-align: center; color: #ffffff; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.3px; }
        .header p { color: rgba(255,255,255,0.85); margin: 6px 0 0; font-size: 13.5px; }
        .content { padding: 32px 30px; line-height: 1.7; font-size: 14.5px; color: #334155; }
        .info-card { background: #f8faff; border-left: 4px solid #1C2280; padding: 16px 20px; border-radius: 0 8px 8px 0; margin: 22px 0; }
        .footer { background: #f8fafc; padding: 22px 30px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; line-height: 1.6; }
      </style>
    </head>
    <body>
      <div class='wrapper'>
        <div class='header'>
          <h1>Application Received</h1>
          <p>Role: " . htmlspecialchars($job_title) . "</p>
        </div>
        <div class='content'>
          <p>Dear <strong>" . htmlspecialchars($applicant_name) . "</strong>,</p>
          {$intro_html}
          <div class='info-card'>
            <p style='margin:0 0 6px;font-weight:700;color:#1C2280;'>Application Summary:</p>
            <p style='margin:0;font-size:13.5px;'><strong>Application Reference:</strong> #APP-" . str_pad((string)$inserted_id, 5, '0', STR_PAD_LEFT) . "</p>
            <p style='margin:4px 0 0;font-size:13.5px;'><strong>Position:</strong> " . htmlspecialchars($job_title) . " (" . htmlspecialchars($department) . ")</p>
            <p style='margin:4px 0 0;font-size:13.5px;'><strong>Submission Date:</strong> " . date('F j, Y, g:i A T') . "</p>
          </div>
          {$next_steps_html}
          <p>If you have any questions or need to provide updated information regarding your application, please reach out to our recruitment desk at <a href='mailto:" . EMAIL_HR . "' style='color:#1C2280;font-weight:600;text-decoration:none;'>" . EMAIL_HR . "</a> referencing your application ID.</p>
          <p style='margin-top:28px;'>Warm regards,<br><strong>Talent Acquisition & Global HR Team</strong><br><span style='color:#CC2228;font-weight:600;'>Vortexsoft Innovations Private Limited</span></p>
        </div>
        <div class='footer'>
          <p style='margin:0 0 4px;'><strong>Vortexsoft Innovations Private Limited</strong></p>
          <p style='margin:0 0 4px;'>Corporate HQ: Pune, Maharashtra, India &bull; Delivery Center: Bengaluru, Karnataka, India</p>
          <p style='margin:0;'><a href='" . SITE_URL . "' style='color:#1C2280;text-decoration:none;font-weight:600;'>" . SITE_DOMAIN . "</a> &bull; Direct: " . PHONE_INDIA . " &bull; HR Desk: " . PHONE_HR . " &bull; Landline: " . PHONE_LANDLINE . "</p>
        </div>
      </div>
    </body>
    </html>";

    $careers_email_addr = function_exists('get_careers_email') ? get_careers_email() : EMAIL_CAREERS;
    // Set $cc to null so careers inbox does NOT receive duplicate auto-reply copy
    send_notification_email($email, 'Application Received: ' . $job_title . ' — Vortexsoft Innovations', $body, SITE_NAME . ' Careers', $careers_email_addr, EMAIL_NO_REPLY, null);
} catch (Throwable $e) {
    error_log('Application email notification error: ' . $e->getMessage());
    if ($db && $inserted_id > 0) {
        try {
            $db->prepare("UPDATE job_applications SET admin_notes = CONCAT(COALESCE(admin_notes,''), '\n[System Notice] Automated notification email failed: ', :err) WHERE id = :id")
               ->execute([':err' => substr($e->getMessage(), 0, 180), ':id' => $inserted_id]);
        } catch (Throwable $t) {}
    }
}

$success_msg_api = $is_client_hiring
    ? 'Your application has been submitted successfully! Our recruitment team will review your profile, soon submit it to our client, and get back to you.'
    : 'Your application has been submitted successfully! Our talent acquisition team will review your profile and contact you within 48 business hours.';

// Return verified success only after actual database persistence
json_response(true, $success_msg_api, [
    'application_id'   => $inserted_id,
    'is_client_hiring' => $is_client_hiring
], 200);
