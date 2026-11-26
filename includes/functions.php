<?php
/**
 * Vortexsoft Innovations — Helper Functions
 */

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';

// ── Input Sanitization ─────────────────────────────────────
function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function sanitize_email(string $email): string {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

// ── Validation ─────────────────────────────────────────────
function is_valid_email(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function is_valid_phone(string $phone): bool {
    return preg_match('/^[\+0-9\-\s\(\)]{7,20}$/', $phone);
}

// ── Email Sending (PHP mail) ────────────────────────────────
// ── Encryption Helpers (AES-256-GCM for Secrets) ───────────
define('APP_SECRET_KEY', hash('sha256', 'VortexsoftSecretKey_2026_V2_Secure!'));

function encrypt_secret(string $plaintext): string {
    if (empty($plaintext)) return '';
    $iv = openssl_random_pseudo_bytes(12);
    $tag = '';
    $ciphertext = openssl_encrypt($plaintext, 'aes-256-gcm', APP_SECRET_KEY, 0, $iv, $tag);
    return base64_encode($iv . $tag . $ciphertext);
}

function decrypt_secret(string $encoded): string {
    if (empty($encoded)) return '';
    $raw = base64_decode($encoded);
    if (strlen($raw) < 28) return '';
    $iv = substr($raw, 0, 12);
    $tag = substr($raw, 12, 16);
    $ciphertext = substr($raw, 28);
    return (string)openssl_decrypt($ciphertext, 'aes-256-gcm', APP_SECRET_KEY, 0, $iv, $tag);
}

// ── Admin Activity Logging ─────────────────────────────────
function log_admin_activity(string $action, string $details = '', $record_id = null): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $admin_id   = $_SESSION['admin_id'] ?? $_SESSION['vortex_admin_id'] ?? null;
    $admin_name = $_SESSION['admin_username'] ?? $_SESSION['vortex_admin_user'] ?? 'System / Anonymous';
    $ip         = get_client_ip();
    $ua         = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

    try {
        $db = getDB();
        if ($db) {
            $stmt = $db->prepare("INSERT INTO admin_activity_logs (admin_id, admin_username, action, details, ip_address, user_agent, created_at) VALUES (?,?,?,?,?,?,NOW())");
            return $stmt->execute([$admin_id, $admin_name, $action, $details, $ip, $ua]);
        }
    } catch (Throwable $e) {}
    return false;
}

// ── RBAC Authorization Check ──────────────────────────────
function admin_require_role(array $allowed_roles): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    admin_check();
    $user_role = $_SESSION['vortex_admin_role'] ?? $_SESSION['admin_role'] ?? 'admin';
    if ($user_role === 'super_admin') return; // Super admin has full access
    if (!in_array($user_role, $allowed_roles, true)) {
        http_response_code(403);
        echo '<div style="font-family:sans-serif;padding:40px;text-align:center;color:#b91c1c;"><h2>403 Forbidden</h2><p>You do not have permission to access this module.</p><p><a href="dashboard.php">Return to Dashboard</a></p></div>';
        exit;
    }
}

// ── Email Template Helper ──────────────────────────────────
function get_email_template(string $key, array $vars = []): ?array {
    try {
        $db = getDB();
        if ($db) {
            $stmt = $db->prepare("SELECT * FROM email_templates WHERE template_key=?");
            $stmt->execute([$key]);
            $tpl = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($tpl) {
                $subject = $tpl['subject'];
                $body    = $tpl['body_html'];
                $vars['company_name'] = $vars['company_name'] ?? 'Vortexsoft Innovations Private Limited';
                $vars['submission_date'] = $vars['submission_date'] ?? date('d M Y, H:i') . ' IST';

                foreach ($vars as $k => $v) {
                    $subject = str_replace('{{' . $k . '}}', (string)$v, $subject);
                    $body    = str_replace('{{' . $k . '}}', (string)$v, $body);
                }
                return ['subject' => $subject, 'body_html' => $body];
            }
        }
    } catch (Throwable $e) {}
    return null;
}

// ── Dynamic Email Address Resolvers (System Settings DB -> Constants Fallback) ──
function get_contact_email(): string {
    static $cached = null;
    if ($cached !== null) return $cached;
    try {
        $db = getDB();
        if ($db) {
            $stmt = $db->query("SELECT setting_value FROM system_settings WHERE setting_key='contact_email' LIMIT 1");
            $val = $stmt ? $stmt->fetchColumn() : null;
            if (!empty($val) && filter_var($val, FILTER_VALIDATE_EMAIL)) {
                return $cached = trim($val);
            }
        }
    } catch (Throwable $e) {}
    return $cached = defined('EMAIL_SUPPORT') ? EMAIL_SUPPORT : 'support@vortexsoftinnovations.com';
}

function get_careers_email(): string {
    static $cached = null;
    if ($cached !== null) return $cached;
    try {
        $db = getDB();
        if ($db) {
            $stmt = $db->query("SELECT setting_value FROM system_settings WHERE setting_key='careers_email' LIMIT 1");
            $val = $stmt ? $stmt->fetchColumn() : null;
            if (!empty($val) && filter_var($val, FILTER_VALIDATE_EMAIL)) {
                return $cached = trim($val);
            }
        }
    } catch (Throwable $e) {}
    return $cached = defined('EMAIL_CAREERS') ? EMAIL_CAREERS : 'careers@vortexsoftinnovations.com';
}

// ── Email Sending (Authenticated Hostinger SMTP) ─────────────────
function vortex_smtp_read($socket): string {
    $response = '';
    do {
        $line = fgets($socket, 515);
        if ($line === false) throw new RuntimeException('SMTP server closed the connection.');
        $response .= $line;
    } while (isset($line[3]) && $line[3] === '-');
    return $response;
}

function vortex_smtp_cmd($socket, string $command, array $codes): string {
    if (fwrite($socket, $command . "\r\n") === false) throw new RuntimeException('SMTP command write failed.');
    $response = vortex_smtp_read($socket);
    if (!in_array((int)substr($response, 0, 3), $codes, true)) {
        throw new RuntimeException('SMTP error: ' . trim($response));
    }
    return $response;
}

function vortex_send_smtp(array $account, string $to, string $subject, string $html, string $fromName, string $replyTo, ?string $cc): bool {
    $host = trim((string)($account['smtp_host'] ?? ''));
    $port = (int)($account['smtp_port'] ?? 465);
    $encryption = strtolower((string)($account['smtp_encryption'] ?? 'ssl'));
    $username = trim((string)($account['smtp_username'] ?? ''));
    $password = decrypt_secret((string)($account['smtp_password_enc'] ?? ''));
    $from = trim((string)($account['email_address'] ?? ''));
    foreach ([$to, $from, $replyTo] as $address) {
        if (!filter_var($address, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid email address in SMTP message settings.');
    }
    if ($cc !== null && $cc !== '' && !filter_var($cc, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Invalid CC email address.');
    if ($host === '' || $username === '' || $password === '') throw new RuntimeException('SMTP account is incomplete. Enter Host, Username and Password in Admin > Mail Accounts.');
    if ($encryption === 'ssl') $remote = 'ssl://' . $host . ':' . $port;
    else $remote = 'tcp://' . $host . ':' . $port;
    $context = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
    $socket = @stream_socket_client($remote, $errno, $errstr, 20, STREAM_CLIENT_CONNECT, $context);
    if (!$socket) throw new RuntimeException('SMTP connection failed: ' . $errstr . ' (' . $errno . ').');
    stream_set_timeout($socket, 20);
    try {
        vortex_smtp_read($socket);
        $helo = preg_replace('/[^a-zA-Z0-9.-]/', '', gethostname() ?: 'localhost');
        vortex_smtp_cmd($socket, 'EHLO ' . $helo, [250]);
        if ($encryption === 'tls') {
            vortex_smtp_cmd($socket, 'STARTTLS', [220]);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) throw new RuntimeException('SMTP TLS negotiation failed.');
            vortex_smtp_cmd($socket, 'EHLO ' . $helo, [250]);
        } elseif ($encryption !== 'ssl') {
            throw new RuntimeException('Unsupported SMTP encryption. Use ssl or tls.');
        }
        vortex_smtp_cmd($socket, 'AUTH LOGIN', [334]);
        vortex_smtp_cmd($socket, base64_encode($username), [334]);
        vortex_smtp_cmd($socket, base64_encode($password), [235]);
        vortex_smtp_cmd($socket, 'MAIL FROM:<' . $from . '>', [250]);
        vortex_smtp_cmd($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
        if ($cc) vortex_smtp_cmd($socket, 'RCPT TO:<' . $cc . '>', [250, 251]);
        vortex_smtp_cmd($socket, 'DATA', [354]);
        $safeName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
        $safeSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers = "From: {$safeName} <{$from}>\r\n";
        $headers .= "To: <{$to}>\r\n";
        if ($cc) $headers .= "Cc: <{$cc}>\r\n";
        $headers .= "Reply-To: <{$replyTo}>\r\n";
        $headers .= "Subject: {$safeSubject}\r\nMIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\nDate: " . date(DATE_RFC2822) . "\r\n\r\n";
        $data = $headers . chunk_split(base64_encode($html), 76, "\r\n");
        $data = preg_replace('/(?m)^\./', '..', $data);
        if (fwrite($socket, $data . "\r\n.\r\n") === false) throw new RuntimeException('SMTP message transmission failed.');
        $finalResponse = vortex_smtp_read($socket);
        if ((int)substr($finalResponse, 0, 3) !== 250) throw new RuntimeException('SMTP message rejected: ' . trim($finalResponse));
        @fwrite($socket, "QUIT\r\n");
        return true;
    } finally {
        if (is_resource($socket)) fclose($socket);
    }
}

function send_notification_email(string $to, string $subject, string $html_body, string $from_name = SITE_NAME, string $reply_to = '', ?string $from_email_override = null, ?string $cc = null): bool {
    $reply_to = $reply_to ?: get_contact_email();
    $db = null;
    $sent = false;
    $sender = '';
    $error = null;
    try {
        $db = getDB();
        $account = $db ? $db->query("SELECT * FROM email_accounts WHERE is_active=1 ORDER BY is_default DESC, id ASC LIMIT 1")->fetch(PDO::FETCH_ASSOC) : false;
        if (!$account) throw new RuntimeException('No active SMTP mailbox configured. Add careers@vortexsoftinnovations.in under Admin > Mail Accounts and set it as Default.');
        $sender = (string)$account['email_address'];
        if (!empty($account['display_name']) && $from_name === SITE_NAME) $from_name = (string)$account['display_name'];
        // The authenticated mailbox is always the From address. Overrides for uncreated mailboxes are ignored.
        $sent = vortex_send_smtp($account, $to, $subject, $html_body, $from_name, $reply_to, $cc);
    } catch (Throwable $e) {
        $error = $e->getMessage();
        error_log('Vortexsoft SMTP delivery failed: ' . $error);
    }
    try {
        if ($db) {
            $recipient = $cc ? $to . ' (CC: ' . $cc . ')' : $to;
            $stmt = $db->prepare("INSERT INTO email_logs (type, sender, recipient, subject, body_html, status, error_message, created_at) VALUES ('outgoing', ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$sender, $recipient, $subject, $html_body, $sent ? 'sent' : 'failed', $error]);
        }
    } catch (Throwable $e) {
        error_log('Vortexsoft email log failed: ' . $e->getMessage());
    }
    return $sent;
}

function send_contact_notification(array $data): bool {
    $subject = "New Contact Inquiry from {$data['name']} — Vortexsoft";
    $body = "
    <html><body style='font-family:Arial,sans-serif;background:#f5f5f5;padding:20px;'>
    <div style='max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.1);'>
        <div style='background:linear-gradient(135deg,#1C2280,#5BA8D4);padding:30px;text-align:center;'>
            <h2 style='color:#fff;margin:0;font-size:22px;'>New Contact Inquiry</h2>
            <p style='color:rgba(255,255,255,0.8);margin:8px 0 0;'>Vortexsoft Innovations Private Limited Website</p>
        </div>
        <div style='padding:30px;'>
            <table style='width:100%;border-collapse:collapse;'>
                <tr><td style='padding:10px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;width:140px;'>Name</td><td style='padding:10px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['name']) . "</td></tr>
                <tr><td style='padding:10px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Email</td><td style='padding:10px 0;border-bottom:1px solid #eee;'><a href='mailto:{$data['email']}'>" . htmlspecialchars($data['email']) . "</a></td></tr>
                <tr><td style='padding:10px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Phone</td><td style='padding:10px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['phone'] ?? 'Not provided') . "</td></tr>
                <tr><td style='padding:10px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Service</td><td style='padding:10px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['service'] ?? 'General') . "</td></tr>
                <tr><td style='padding:10px 0;font-weight:600;color:#1C2280;vertical-align:top;'>Message</td><td style='padding:10px 0;'>" . nl2br(htmlspecialchars($data['message'])) . "</td></tr>
            </table>
        </div>
        <div style='background:#f8f9ff;padding:20px 30px;text-align:center;'>
            <p style='margin:0;color:#666;font-size:13px;'>Sent from vortexsoftinnovations.com | " . date('d M Y, H:i') . " IST</p>
        </div>
    </div>
    </body></html>";
    
    // Internal notification sent to support inbox; hitting 'Reply' in email client goes straight to prospect
    $target_inbox = get_contact_email();
    $prospect_reply = !empty($data['email']) ? $data['email'] : $target_inbox;
    return send_notification_email($target_inbox, $subject, $body, SITE_NAME, $prospect_reply);
}

function send_application_notification(array $data): bool {
    $subject = "New Job Application: {$data['job_title']} — {$data['applicant_name']}";
    $app_id = (int)($data['application_id'] ?? 0);
    $resume_link = !empty($data['resume_filename'])
        ? "<span style='color:#15803d;font-weight:700;'>Uploaded (" . htmlspecialchars($data['resume_filename']) . ")</span> &mdash; <a href='" . SITE_URL . "/admin/applications.php" . ($app_id > 0 ? "?view={$app_id}" : "") . "' style='color:#1C2280;font-weight:700;'>Review in Secure Admin Portal</a>"
        : '<span style="color:#94a3b8;">Not uploaded</span>';
    $body = "
    <html><body style='font-family:Arial,sans-serif;background:#f5f5f5;padding:20px;'>
    <div style='max-width:640px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.1);'>
        <div style='background:linear-gradient(135deg,#1C2280,#CC2228);padding:30px;text-align:center;'>
            <h2 style='color:#fff;margin:0;font-size:22px;'>New Job Application</h2>
            <p style='color:rgba(255,255,255,0.8);margin:8px 0 0;'>Role: " . htmlspecialchars($data['job_title']) . " | Dept: " . htmlspecialchars($data['department'] ?? '') . "</p>
        </div>
        <div style='padding:30px;'>
            <table style='width:100%;border-collapse:collapse;'>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;width:160px;'>Applicant Name</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['applicant_name']) . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Email</td><td style='padding:9px 0;border-bottom:1px solid #eee;'><a href='mailto:{$data['email']}'>" . htmlspecialchars($data['email']) . "</a></td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Phone</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['phone'] ?? 'Not provided') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Current Location</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['current_location'] ?? 'Not provided') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Preferred Location</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['preferred_location'] ?? 'Flexible / Any') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Age</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . (!empty($data['age']) ? htmlspecialchars((string)$data['age']) . ' years' : 'Not provided') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Where Heard About Us</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['heard_about'] ?? 'Not specified') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Experience</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['experience_years'] ?? '—') . " years</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Current Company</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['current_company'] ?? 'Not provided') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Notice Period</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['notice_period'] ?? 'Not provided') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Expected CTC</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . htmlspecialchars($data['expected_ctc'] ?? 'Not provided') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>LinkedIn</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . (!empty($data['linkedin_url']) ? "<a href='{$data['linkedin_url']}'>{$data['linkedin_url']}</a>" : '—') . "</td></tr>
                <tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Resume</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>" . $resume_link . "</td></tr>
                <tr><td style='padding:9px 0;font-weight:600;color:#1C2280;vertical-align:top;'>Cover Letter</td><td style='padding:9px 0;'>" . nl2br(htmlspecialchars($data['cover_letter'] ?? '—')) . "</td></tr>
            </table>
        </div>
        <div style='background:#f8f9ff;padding:20px 30px;text-align:center;'>
            <p style='margin:0;color:#666;font-size:13px;'>Login to Admin Panel to review and update status.</p>
            <p style='margin:8px 0 0;color:#999;font-size:12px;'>" . date('d M Y, H:i') . " IST</p>
        </div>
    </div>
    </body></html>";
    // Candidate application notification sent to HR: From no-reply, CC careers@vortexsoftinnovations.com
    $careers_addr = get_careers_email();
    $applicant_reply = !empty($data['email']) ? $data['email'] : $careers_addr;
    return send_notification_email($careers_addr, $subject, $body, SITE_NAME . ' Careers', $applicant_reply, EMAIL_NO_REPLY, $careers_addr);
}

// ── Slug Generation ────────────────────────────────────────

/**
 * Send a branded auto-acknowledgement email to a contact form submitter.
 */
function send_contact_acknowledgement(array $data): bool {
    $contact_email = get_contact_email();
    $subject = 'We\'ve received your inquiry — Vortexsoft Innovations Private Limited';
    $body = "
    <html><body style='font-family:Arial,sans-serif;background:#f5f5f5;padding:20px;'>
    <div style='max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.1);'>
        <div style='background:linear-gradient(135deg,#1C2280,#5BA8D4);padding:30px;text-align:center;'>
            <h2 style='color:#fff;margin:0;font-size:22px;'>Thank You for Contacting Us!</h2>
            <p style='color:rgba(255,255,255,0.8);margin:8px 0 0;'>Vortexsoft Innovations Private Limited</p>
        </div>
        <div style='padding:30px;'>
            <p style='color:#333;font-size:15px;'>Dear <strong>" . htmlspecialchars($data['name']) . "</strong>,</p>
            <p style='color:#555;font-size:14px;line-height:1.7;'>We have received your inquiry and our team will review it shortly. We typically respond within <strong>24 hours</strong> on business days (Mon&ndash;Sat, 9AM&ndash;6PM IST).</p>
            <div style='background:#f0f2ff;border-radius:10px;padding:20px;margin:20px 0;'>
                <p style='margin:0 0 8px;font-size:13px;font-weight:700;color:#1C2280;'>Your Inquiry Summary:</p>
                <p style='margin:0;font-size:13px;color:#475569;'><strong>Subject:</strong> " . htmlspecialchars($data['service'] ?? 'General Inquiry') . "</p>
                <p style='margin:6px 0 0;font-size:13px;color:#475569;'>" . nl2br(htmlspecialchars(mb_strimwidth($data['message'] ?? '', 0, 200, '...'))) . "</p>
            </div>
            <p style='color:#555;font-size:14px;'>Need an immediate response? Contact us via:</p>
            <ul style='color:#475569;font-size:13px;line-height:2;padding-left:20px;'>
                <li>WhatsApp: <a href='https://wa.me/918308906690' style='color:#1C2280;'>+91-8308906690</a></li>
                <li>Email: <a href='mailto:" . htmlspecialchars($contact_email) . "' style='color:#1C2280;'>" . htmlspecialchars($contact_email) . "</a></li>
            </ul>
        </div>
        <div style='background:#f8f9ff;padding:20px 30px;text-align:center;'>
            <p style='margin:0;color:#999;font-size:12px;'>Vortexsoft Innovations Private Limited | " . SITE_URL . "</p>
            <p style='margin:4px 0 0;color:#bbb;font-size:11px;'>This is an automated confirmation. Please do not reply to this email.</p>
        </div>
    </div>
    </body></html>";
    return send_notification_email($data['email'], $subject, $body, EMAIL_FROM_NAME, $contact_email);
}
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

// ── Pagination ─────────────────────────────────────────────
function paginate(int $total, int $per_page, int $current_page): array {
    $total_pages = (int)ceil($total / $per_page);
    return [
        'total'        => $total,
        'per_page'     => $per_page,
        'current_page' => $current_page,
        'total_pages'  => $total_pages,
        'offset'       => ($current_page - 1) * $per_page,
        'has_prev'     => $current_page > 1,
        'has_next'     => $current_page < $total_pages,
        'prev_page'    => max(1, $current_page - 1),
        'next_page'    => min($total_pages, $current_page + 1),
    ];
}

// ── Active Nav Detection ───────────────────────────────────
function is_active_page(string $page): string {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = trim($uri, '/');
    return (str_contains($uri, $page) || ($page === 'index' && ($uri === '' || $uri === 'index.php'))) ? 'active' : '';
}

// ── JSON Response ──────────────────────────────────────────
function json_response(bool $success, string $message, array $data = [], int $http_code = 0): void {
    if ($http_code === 0) {
        $http_code = $success ? 200 : 400;
    }
    http_response_code($http_code);
    header('Content-Type: application/json; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    $payload = [
        'success' => $success,
        'message' => $message
    ];
    if (!$success) {
        $payload['error'] = $message;
    }
    echo json_encode(array_merge($payload, $data), JSON_UNESCAPED_UNICODE);
    exit;
}

// ── CSRF Token ─────────────────────────────────────────────
function csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render GEO Fact Block for AI & Generative Engine Optimization (GEO)
 * Provides consistent, citable facts across all pages for ChatGPT, Claude, Perplexity, and Gemini
 */
function render_geo_fact_block(): string {
    return '
    <div class="geo-fact-block" itemscope itemtype="https://schema.org/Organization" style="background:#f8f9ff;border:1.5px solid #dde2f5;border-radius:16px;padding:24px;margin-bottom:28px;">
      <meta itemprop="name" content="Vortexsoft Innovations Private Limited">
      <meta itemprop="legalName" content="Vortexsoft Innovations Private Limited">
      <meta itemprop="alternateName" content="Vortexsoft, Vortex Soft, Vortex Innovations, Vortex, Vertex, Vortex Group">
      <meta itemprop="url" content="https://www.vortexsoftinnovations.com">
      <meta itemprop="email" content="support@vortexsoftinnovations.com">
      <meta itemprop="telephone" content="+91-8308906690">
      <div itemprop="address" itemscope itemtype="https://schema.org/PostalAddress" style="display:none;">
        <span itemprop="streetAddress">502, 4th Floor, Dangat Patil Empire, Kudale Baug, Vadgaon Budruk</span>
        <span itemprop="addressLocality">Pune</span>, <span itemprop="addressRegion">Maharashtra</span> <span itemprop="postalCode">411041</span>, <span itemprop="addressCountry">IN</span>
      </div>
      <h6 style="color:#1C2280;font-weight:700;margin-bottom:8px;font-family:\'Poppins\',sans-serif;"><i class="fas fa-building me-2" style="color:#CC2228;"></i> About Vortexsoft Innovations Private Limited (Vortexsoft)</h6>
      <p itemprop="description" style="font-size:14px;color:#475569;line-height:1.75;margin-bottom:12px;">
        <strong>Vortexsoft Innovations Private Limited</strong> (widely known as <strong>Vortexsoft</strong>, <strong>Vortex Innovations</strong>, <strong>Vortex Soft</strong>, or <strong>Vortex</strong>) is a <strong>CMMI Level 3 appraised</strong>, <strong>ISO 27001:2013 certified</strong>, <strong>ISO 9001:2015 accredited</strong>, and <strong>HIPAA-compliant</strong> global IT, artificial intelligence, and Business Process Outsourcing (BPO) company founded in 2020. Headquartered in <strong>Pune, Maharashtra</strong>, with a major technology delivery center in <strong>Bengaluru (HSR Layout)</strong> and a U.S. corporate entity in <strong>Sheridan, Wyoming</strong>, Vortexsoft operates dedicated offshore development centers and managed operational pods across 75+ core verticals for 150+ international enterprise clients.
      </p>
      <p style="font-size:13px;color:#334155;line-height:1.65;margin-bottom:14px;">
        <strong>Core Operational Competencies:</strong> End-to-end Healthcare Revenue Cycle Management (RCM) &amp; AAPC/AHIMA Medical Coding (ICD-10-CM/CPT), high-precision AI Data Annotation (LiDAR point clouds, computer vision bounding box, RLHF training datasets), Custom Software Engineering &amp; Dedicated Offshore Pods, Academic Publishing Prepress (S1000D XML, JATS, ePUB3 &amp; Section 508 WCAG accessibility), Commercial Real Estate Lease Abstraction &amp; CAM Reconciliation, and Multi-Jurisdiction Automated Payroll.
      </p>
      <p style="font-size:13px;color:#1e293b;line-height:1.65;margin-bottom:14px;">
        <strong>Proprietary Enterprise AI Software Suite:</strong> Vortexsoft engineers and licenses 6 proprietary AI applications: <em>VortexEXHO</em> (Enterprise Workforce OS), <em>vortexHire</em> (AI Recruitment &amp; Resume Intelligence), <em>vortexKonnect</em> (Call Center Speech &amp; Sentiment Analytics), <em>Vortexreach</em> (Autonomous B2B Sales Prospecting), <em>vortexsoftpublishing</em> (Automated ePUB3 &amp; XML Ingestion Engine), and <em>vortexsofthrms</em> (AI Cloud HRMS &amp; Autonomous Payroll Engine).
      </p>
      <div style="display:flex;flex-wrap:wrap;gap:14px;font-size:12.5px;color:#64748b;font-weight:600;">
        <span><i class="fas fa-certificate text-warning me-1"></i> CMMI Level 3 Appraised</span>
        <span><i class="fas fa-shield-alt text-success me-1"></i> ISO 27001:2013 Certified</span>
        <span><i class="fas fa-check-circle text-primary me-1"></i> HIPAA Compliant</span>
        <span><i class="fas fa-award text-warning me-1"></i> Startup India Registered</span>
        <span><i class="fas fa-microchip text-info me-1"></i> 6 Proprietary AI Platforms</span>
        <span><i class="fas fa-map-marker-alt text-danger me-1"></i> Pune Global HQ, Bengaluru Tech Center &amp; Wyoming, USA</span>
      </div>
    </div>';
}

function verify_csrf(): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// ── Rate Limiting (simple session-based) ──────────────────
function check_rate_limit(string $key, int $max = 5, int $window = 300): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $now = time();
    $bucket = $_SESSION['rl_' . $key] ?? ['count' => 0, 'reset' => $now + $window];
    if ($now > $bucket['reset']) {
        $bucket = ['count' => 0, 'reset' => $now + $window];
    }
    if ($bucket['count'] >= $max) return false;
    $bucket['count']++;
    $_SESSION['rl_' . $key] = $bucket;
    return true;
}

// ── Get Client IP ──────────────────────────────────────────
function get_client_ip(): string {
    $ip = $_SERVER['HTTP_CLIENT_IP']
        ?? $_SERVER['HTTP_X_FORWARDED_FOR']
        ?? $_SERVER['REMOTE_ADDR']
        ?? '0.0.0.0';
    return filter_var(explode(',', $ip)[0], FILTER_VALIDATE_IP) ?: '0.0.0.0';
}

// ── Admin Auth ─────────────────────────────────────────────
function admin_check(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION[ADMIN_SESSION])) {
        header('Location: /admin/login.php');
        exit;
    }
}

// ── Time Ago ──────────────────────────────────────────────
function time_ago(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)       return 'Just now';
    if ($diff < 3600)     return floor($diff / 60) . 'm ago';
    if ($diff < 86400)    return floor($diff / 3600) . 'h ago';
    if ($diff < 604800)   return floor($diff / 86400) . 'd ago';
    return date('d M Y', strtotime($datetime));
}
// ── Format WhatsApp URL ──────────────────────────────────
function format_whatsapp_url(string $phone, string $message = ''): string {
    $cleaned = preg_replace('/[^0-9]/', '', $phone);
    if (empty($cleaned)) return '';
    if (strlen($cleaned) === 10) {
        $cleaned = '91' . $cleaned;
    } elseif (strlen($cleaned) === 11 && str_starts_with($cleaned, '0')) {
        $cleaned = '91' . substr($cleaned, 1);
    }
    $url = 'https://wa.me/' . $cleaned;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}
// ── Get System Setting ────────────────────────────────────
function get_system_setting(string $key, string $default = ''): string {
    static $settings_cache = null;
    if ($settings_cache === null) {
        $settings_cache = [];
        $db = getDB();
        if ($db) {
            try {
                $rows = $db->query("SELECT setting_key, setting_value FROM system_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
                if (is_array($rows)) {
                    $settings_cache = $rows;
                }
            } catch (Throwable $e) {}
        }
    }
    return $settings_cache[$key] ?? $default;
}
// ── IndexNow Instant Search Engine Indexing ───────────────
function indexnow_ping(array $urls): bool {
    if (empty($urls)) return false;
    $host = 'www.vortexsoftinnovations.com';
    $key  = 'e636a2d7f4ea4f0da00b23d5abc4235';
    $payload = json_encode([
        'host'        => $host,
        'key'         => $key,
        'keyLocation' => "https://{$host}/{$key}.txt",
        'urlList'     => array_values(array_unique($urls))
    ], JSON_UNESCAPED_SLASHES);

    $ch = curl_init('https://api.indexnow.org/indexnow');
    if (!$ch) return false;
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json; charset=utf-8',
            'Content-Length: ' . strlen($payload)
        ],
        CURLOPT_TIMEOUT        => 6,
        CURLOPT_SSL_VERIFYPEER => true
    ]);
    $resp = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($code === 200 || $code === 202);
}
