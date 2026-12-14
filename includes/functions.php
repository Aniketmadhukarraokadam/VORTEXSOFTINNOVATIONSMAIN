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

// ── App Environment Variable Reader ────────────────────────
if (!function_exists('get_app_env')) {
    function get_app_env(string $key, $default = null) {
        static $env = null;
        if ($env === null) {
            $env = [];
            $candidates = [
                __DIR__ . '/../config/.env',
                __DIR__ . '/../.env',
                dirname(__DIR__) . '/config/.env',
                dirname(__DIR__) . '/.env'
            ];
            foreach ($candidates as $f) {
                if (file_exists($f)) {
                    $p = @parse_ini_file($f, false, INI_SCANNER_RAW);
                    if (is_array($p)) {
                        $env = array_merge($env, $p);
                    }
                }
            }
        }
        if (isset($env[$key])) return $env[$key];
        $srv = getenv($key);
        if ($srv !== false && $srv !== '') return $srv;
        if (isset($_ENV[$key])) return $_ENV[$key];
        if (isset($_SERVER[$key])) return $_SERVER[$key];
        return $default;
    }
}

// ── Pure PHP Direct SMTP Socket Engine ───────────────────────
function smtp_socket_send(string $to, string $subject, string $html_body, array $config): array {
    $host     = trim($config['host'] ?? 'smtp.hostinger.com');
    $port     = (int)($config['port'] ?? 465);
    $enc      = strtolower(trim($config['encryption'] ?? ($port === 465 ? 'ssl' : 'tls')));
    $user     = trim($config['username'] ?? '');
    $pass     = trim($config['password'] ?? '');
    $fromMail = trim($config['from_email'] ?? (!empty($user) ? $user : get_contact_email()));
    $fromName = trim($config['from_name'] ?? SITE_NAME);
    $replyTo  = trim($config['reply_to'] ?? $fromMail);
    $cc       = trim($config['cc'] ?? '');
    $timeout  = (int)($config['timeout'] ?? 6);

    if (empty($host) || empty($to)) {
        return ['success' => false, 'error' => 'Missing SMTP host or recipient address'];
    }

    $protocol = ($enc === 'ssl' || $port === 465) ? 'ssl://' : 'tcp://';
    $remote   = $protocol . $host . ':' . $port;

    $ctx = stream_context_create([
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true
        ]
    ]);

    $socket = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $ctx);
    if (!$socket) {
        return ['success' => false, 'error' => "Connection failed to {$remote}: [{$errno}] {$errstr}"];
    }

    stream_set_timeout($socket, $timeout);

    $readResp = function($expectedCode = 250) use ($socket) {
        $data = '';
        while ($line = fgets($socket, 512)) {
            $data .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') {
                break;
            }
        }
        $code = (int)substr($data, 0, 3);
        return [
            'code' => $code,
            'raw'  => trim($data),
            'ok'   => ($code === (int)$expectedCode)
        ];
    };

    $sendCommand = function(string $cmd, $expectedCode = 250) use ($socket, $readResp) {
        fputs($socket, $cmd . "\r\n");
        return $readResp($expectedCode);
    };

    // 1. Initial Greeting (220)
    $greet = $readResp(220);
    if (!$greet['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'Server greeting failed: ' . $greet['raw']];
    }

    // 2. EHLO Handshake
    $ehlo = $sendCommand('EHLO vortexsoftinnovations.com', 250);
    if (!$ehlo['ok']) {
        $ehlo = $sendCommand('HELO vortexsoftinnovations.com', 250);
    }

    // 3. STARTTLS Negotiation if port 587 or tls
    if ($enc === 'tls' || ($port === 587 && $enc !== 'ssl')) {
        $stls = $sendCommand('STARTTLS', 220);
        if ($stls['ok']) {
            $crypto = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            if (!$crypto) {
                fclose($socket);
                return ['success' => false, 'error' => 'TLS crypto negotiation failed'];
            }
            $sendCommand('EHLO vortexsoftinnovations.com', 250);
        }
    }

    // 4. Authenticated Login
    if (!empty($user) && !empty($pass)) {
        $auth = $sendCommand('AUTH LOGIN', 334);
        if (!$auth['ok']) {
            fclose($socket);
            return ['success' => false, 'error' => 'AUTH LOGIN rejected: ' . $auth['raw']];
        }

        $usrResp = $sendCommand(base64_encode($user), 334);
        if (!$usrResp['ok']) {
            fclose($socket);
            return ['success' => false, 'error' => 'SMTP Username rejected: ' . $usrResp['raw']];
        }

        $pwdResp = $sendCommand(base64_encode($pass), 235);
        if (!$pwdResp['ok']) {
            fclose($socket);
            return ['success' => false, 'error' => 'SMTP Password rejected: ' . $pwdResp['raw']];
        }
    }

    // 5. MAIL FROM
    $envFrom = !empty($user) ? $user : $fromMail;
    $mailFrom = $sendCommand("MAIL FROM:<{$envFrom}>", 250);
    if (!$mailFrom['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'MAIL FROM rejected: ' . $mailFrom['raw']];
    }

    // 6. RCPT TO (with strict recipient deduplication against $to)
    $cleanTo = trim($to);
    $rcpt = $sendCommand("RCPT TO:<{$cleanTo}>", 250);
    if (!$rcpt['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => "RCPT TO <{$cleanTo}> rejected: " . $rcpt['raw']];
    }

    // Track all delivered recipients so no address ever receives duplicate emails
    $deliveredRecipients = [strtolower($cleanTo) => true];
    $cleanCcList = [];

    if (!empty($cc)) {
        $rawCcList = is_array($cc) ? $cc : preg_split('/[,;\s]+/', (string)$cc);
        foreach ($rawCcList as $singleCc) {
            $singleCc = trim($singleCc, " \t\n\r\0\x0B<>\"'");
            if (!empty($singleCc) && filter_var($singleCc, FILTER_VALIDATE_EMAIL)) {
                $lowerCc = strtolower($singleCc);
                if (!isset($deliveredRecipients[$lowerCc])) {
                    $deliveredRecipients[$lowerCc] = true;
                    $cleanCcList[] = $singleCc;
                    $sendCommand("RCPT TO:<{$singleCc}>", 250);
                }
            }
        }
    }

    // 7. DATA
    $dataCmd = $sendCommand('DATA', 354);
    if (!$dataCmd['ok']) {
        fclose($socket);
        return ['success' => false, 'error' => 'DATA command rejected: ' . $dataCmd['raw']];
    }

    // Anti-Spam: Build clean plain-text alternative (RFC 2046 Multipart/Alternative)
    $plainText = strip_tags(preg_replace('/<br\s*\/?>/i', "\n", preg_replace('/<\/p>/i', "\n\n", $html_body)));
    $plainText = html_entity_decode(trim(preg_replace("/\n{3,}/", "\n\n", $plainText)), ENT_QUOTES, 'UTF-8');

    $boundary  = "=_vortex_" . md5(uniqid((string)mt_rand(), true));
    $encSubj   = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $encFrom   = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
    $domainHost = parse_url(SITE_URL, PHP_URL_HOST) ?: 'vortexsoftinnovations.com';
    $msgId     = '<' . bin2hex(random_bytes(16)) . '@' . $domainHost . '>';
    
    $headers = [
        "Date: " . date('r'),
        "To: <{$cleanTo}>",
        "From: {$encFrom} <{$fromMail}>",
        "Reply-To: <{$replyTo}>",
        "Subject: {$encSubj}",
        "Message-ID: {$msgId}",
        "X-Mailer: Vortexsoft-Engine/2.5 (Enterprise SMTP)",
        "Organization: Vortexsoft Innovations Private Limited",
        "Auto-Submitted: auto-replied",
        "X-Auto-Response-Suppress: All",
        "Precedence: auto_reply",
        "X-Priority: 3",
        "MIME-Version: 1.0",
        "Content-Type: multipart/alternative; boundary=\"{$boundary}\""
    ];
    if (!empty($cleanCcList)) {
        $headers[] = "Cc: " . implode(', ', array_map(fn($e) => "<{$e}>", $cleanCcList));
    }

    $bodyParts = "--{$boundary}\r\n" .
                 "Content-Type: text/plain; charset=UTF-8\r\n" .
                 "Content-Transfer-Encoding: base64\r\n\r\n" .
                 chunk_split(base64_encode($plainText)) . "\r\n" .
                 "--{$boundary}\r\n" .
                 "Content-Type: text/html; charset=UTF-8\r\n" .
                 "Content-Transfer-Encoding: base64\r\n\r\n" .
                 chunk_split(base64_encode($html_body)) . "\r\n" .
                 "--{$boundary}--\r\n";

    $rawMsg = implode("\r\n", $headers) . "\r\n\r\n" . $bodyParts . ".\r\n";
    fputs($socket, $rawMsg);

    $dataResp = $readResp(250);
    $sendCommand('QUIT', 221);
    fclose($socket);

    if ($dataResp['ok']) {
        return ['success' => true, 'message' => 'Delivered successfully via authenticated SMTP'];
    }

    return ['success' => false, 'error' => 'Message delivery rejected: ' . $dataResp['raw']];
}

// ── Diagnostic Tool for SMTP Connection & Auth Testing ───────
function test_smtp_diagnostic(string $host, int $port, string $enc = '', string $user = '', string $pass = ''): array {
    $enc = strtolower(trim($enc));
    if (empty($enc)) {
        $enc = ($port === 465) ? 'ssl' : 'tls';
    }

    $protocol = ($enc === 'ssl' || $port === 465) ? 'ssl://' : 'tcp://';
    $remote = $protocol . $host . ':' . $port;

    $ctx = stream_context_create([
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ]);

    $t0 = microtime(true);
    $socket = @stream_socket_client($remote, $errno, $errstr, 5, STREAM_CLIENT_CONNECT, $ctx);
    if (!$socket) {
        return [
            'ok'      => false,
            'step'    => 'connect',
            'message' => "Could not open connection to {$remote} (Error {$errno}: {$errstr})"
        ];
    }

    stream_set_timeout($socket, 5);
    $greet = fgets($socket, 512);
    if (substr($greet, 0, 3) !== '220') {
        fclose($socket);
        return [
            'ok'      => false,
            'step'    => 'greeting',
            'message' => "Invalid server greeting: " . trim($greet)
        ];
    }

    fputs($socket, "EHLO vortexsoftinnovations.com\r\n");
    $ehloResp = '';
    while ($line = fgets($socket, 512)) {
        $ehloResp .= $line;
        if (strlen($line) >= 4 && $line[3] === ' ') break;
    }

    if ($enc === 'tls' || ($port === 587 && $enc !== 'ssl')) {
        fputs($socket, "STARTTLS\r\n");
        $tlsResp = fgets($socket, 512);
        if (substr($tlsResp, 0, 3) === '220') {
            if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($socket);
                return [
                    'ok'      => false,
                    'step'    => 'tls_negotiation',
                    'message' => 'Connected, but TLS crypto handshake failed.'
                ];
            }
            fputs($socket, "EHLO vortexsoftinnovations.com\r\n");
            while ($line = fgets($socket, 512)) {
                if (strlen($line) >= 4 && $line[3] === ' ') break;
            }
        }
    }

    $authSuccess = null;
    $authMsg = '';
    if (!empty($user) && !empty($pass)) {
        fputs($socket, "AUTH LOGIN\r\n");
        $a1 = fgets($socket, 512);
        if (substr($a1, 0, 3) === '334') {
            fputs($socket, base64_encode($user) . "\r\n");
            $a2 = fgets($socket, 512);
            fputs($socket, base64_encode($pass) . "\r\n");
            $a3 = fgets($socket, 512);
            if (substr($a3, 0, 3) === '235') {
                $authSuccess = true;
            } else {
                $authSuccess = false;
                $authMsg = trim($a3);
            }
        }
    }

    fputs($socket, "QUIT\r\n");
    fclose($socket);
    $latency = (int)round((microtime(true) - $t0) * 1000);

    if ($authSuccess === false) {
        return [
            'ok'      => false,
            'step'    => 'auth',
            'latency' => $latency,
            'message' => "Server reachable ({$latency}ms), but authentication failed for user '{$user}': {$authMsg}"
        ];
    }

    $msg = "SMTP Server {$host}:{$port} ({$enc}) is responsive ({$latency}ms).";
    if ($authSuccess === true) {
        $msg .= " Authentication as '{$user}' verified successfully!";
    }

    return [
        'ok'      => true,
        'latency' => $latency,
        'message' => $msg
    ];
}

// ── Resolve Active SMTP Configuration ──────────────────────
function get_active_smtp_config(?string $preferred_from = null): ?array {
    // 1. Check database email_accounts table
    try {
        $db = getDB();
        if ($db) {
            $stmt = $db->query("SELECT * FROM email_accounts WHERE is_active = 1 ORDER BY is_default DESC, id DESC LIMIT 1");
            $acc = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : null;
            if ($acc && !empty($acc['smtp_host'])) {
                $pwd = !empty($acc['smtp_password_enc']) ? decrypt_secret($acc['smtp_password_enc']) : '';
                return [
                    'source'     => 'database',
                    'host'       => $acc['smtp_host'],
                    'port'       => (int)($acc['smtp_port'] ?: 465),
                    'encryption' => $acc['smtp_encryption'] ?: 'ssl',
                    'username'   => $acc['smtp_username'] ?: '',
                    'password'   => $pwd,
                    'from_email' => $acc['email_address'] ?: ($preferred_from ?: get_contact_email()),
                    'from_name'  => $acc['display_name'] ?: SITE_NAME,
                    'reply_to'   => $acc['email_address'] ?: get_contact_email()
                ];
            }
        }
    } catch (Throwable $t) {}

    // 2. Check config/.env / server environment
    $envHost = get_app_env('SMTP_HOST');
    if (!empty($envHost)) {
        $envPort = (int)(get_app_env('SMTP_PORT', 465));
        $envEnc  = get_app_env('SMTP_SECURE', ($envPort === 465 ? 'ssl' : 'tls'));
        $envUser = get_app_env('SMTP_USER', '');
        $envPass = get_app_env('SMTP_PASS', '');
        $envFrom = get_app_env('SMTP_FROM_EMAIL', $preferred_from ?: (!empty($envUser) ? $envUser : get_contact_email()));
        $envName = get_app_env('SMTP_FROM_NAME', SITE_NAME);

        return [
            'source'     => 'env',
            'host'       => $envHost,
            'port'       => $envPort,
            'encryption' => $envEnc,
            'username'   => $envUser,
            'password'   => $envPass,
            'from_email' => $envFrom,
            'from_name'  => $envName,
            'reply_to'   => $envFrom
        ];
    }

    // 3. Sensible Hostinger defaults
    return [
        'source'     => 'default',
        'host'       => 'smtp.hostinger.com',
        'port'       => 465,
        'encryption' => 'ssl',
        'username'   => defined('EMAIL_CAREERS') ? EMAIL_CAREERS : 'careers@vortexsoftinnovations.com',
        'password'   => '',
        'from_email' => $preferred_from ?: (defined('EMAIL_CAREERS') ? EMAIL_CAREERS : 'careers@vortexsoftinnovations.com'),
        'from_name'  => SITE_NAME,
        'reply_to'   => defined('EMAIL_SUPPORT') ? EMAIL_SUPPORT : 'support@vortexsoftinnovations.com'
    ];
}

// ── Email Sending (SMTP Socket + Native Mail Fallback + Diagnostic Logging) ──
function send_notification_email(
    string $to, 
    string $subject, 
    string $html_body, 
    string $from_name = SITE_NAME, 
    string $reply_to = '', 
    ?string $from_email_override = null, 
    ?string $cc = null,
    ?array $custom_smtp = null
): bool {
    // If reply_to is empty, default to contact email
    if (empty($reply_to)) {
        $reply_to = get_contact_email();
    }

    $from_email = !empty($from_email_override) ? $from_email_override : get_contact_email();

    // Strict CC de-duplication: eliminate duplicates and any address matching primary $to
    $cleanCc = null;
    if (!empty($cc)) {
        $rawCc = is_array($cc) ? $cc : preg_split('/[,;\s]+/', (string)$cc);
        $filtered = [];
        $lowerTo = strtolower(trim($to));
        foreach ($rawCc as $cItem) {
            $cItem = trim($cItem, " \t\n\r\0\x0B<>\"'");
            if (!empty($cItem) && filter_var($cItem, FILTER_VALIDATE_EMAIL)) {
                $lowerItem = strtolower($cItem);
                if ($lowerItem !== $lowerTo && !in_array($lowerItem, array_map('strtolower', $filtered), true)) {
                    $filtered[] = $cItem;
                }
            }
        }
        if (!empty($filtered)) {
            $cleanCc = implode(', ', $filtered);
        }
    }

    // Resolve SMTP settings
    $smtp_config = $custom_smtp ?: get_active_smtp_config($from_email);
    if (!empty($from_name) && $smtp_config) {
        $smtp_config['from_name'] = $from_name;
    }
    if (!empty($reply_to) && $smtp_config) {
        $smtp_config['reply_to'] = $reply_to;
    }
    if ($smtp_config) {
        $smtp_config['cc'] = $cleanCc;
    }

    $sent = false;
    $delivery_method = 'none';
    $err_msg = null;

    // STEP 1: Attempt Authenticated SMTP if host and credentials configured
    if ($smtp_config && !empty($smtp_config['host']) && !empty($smtp_config['username']) && !empty($smtp_config['password'])) {
        $smtpResult = smtp_socket_send($to, $subject, $html_body, $smtp_config);
        if ($smtpResult['success']) {
            $sent = true;
            $delivery_method = 'smtp';
        } else {
            $err_msg = 'SMTP delivery failed: ' . ($smtpResult['error'] ?? 'Unknown error');
        }
    }

    // STEP 2: Fallback to native PHP mail() if SMTP was not used or failed
    if (!$sent) {
        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: {$from_name} <{$from_email}>\r\n";
        $headers .= "Reply-To: {$reply_to}\r\n";
        if (!empty($cleanCc)) {
            $headers .= "Cc: {$cleanCc}\r\n";
        }
        $headers .= "Auto-Submitted: auto-replied\r\n";
        $headers .= "X-Auto-Response-Suppress: All\r\n";
        $headers .= "Organization: Vortexsoft Innovations Private Limited\r\n";
        $headers .= "X-Priority: 3\r\n";
        $headers .= "X-Mailer: Vortexsoft-PHP/" . phpversion() . "\r\n";

        $envelope = "-f " . escapeshellarg($from_email);
        $nativeSent = @mail($to, $subject, $html_body, $headers, $envelope);
        if ($nativeSent) {
            $sent = true;
            $delivery_method = 'native_mail';
            $err_msg = null;
        } else {
            $nativeError = 'Native mail() returned false. Server SMTP configuration required.';
            $err_msg = $err_msg ? ($err_msg . ' | ' . $nativeError) : $nativeError;
        }
    }

    // STEP 3: Record transaction in email_logs
    $status = $sent ? 'sent' : 'failed';
    try {
        $db = getDB();
        if ($db) {
            $recipient_log = !empty($cleanCc) ? "{$to} (CC: {$cleanCc})" : $to;
            $stmtLog = $db->prepare("INSERT INTO email_logs (type, sender, recipient, subject, body_html, status, error_message, created_at) VALUES ('outgoing', ?, ?, ?, ?, ?, ?, NOW())");
            $stmtLog->execute([$from_email, $recipient_log, $subject, $html_body, $status, $err_msg]);
        }
    } catch (Throwable $e) {}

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
    $is_client = !empty($data['is_client_hiring']);
    $client_prefix = $is_client ? '[Client Requirement] ' : '';
    $subject = "{$client_prefix}New Job Application: {$data['job_title']} — {$data['applicant_name']}";
    $app_id = (int)($data['application_id'] ?? 0);
    $hiring_mode_row = $is_client
        ? "<tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Hiring Mode</td><td style='padding:9px 0;border-bottom:1px solid #eee;'><span style='background:#fef3c7;color:#92400e;font-weight:700;padding:3px 10px;border-radius:100px;font-size:12px;'>For Client Submission</span></td></tr>"
        : "<tr><td style='padding:9px 0;border-bottom:1px solid #eee;font-weight:600;color:#1C2280;'>Hiring Mode</td><td style='padding:9px 0;border-bottom:1px solid #eee;'>Internal (Vortexsoft Team)</td></tr>";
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
                {$hiring_mode_row}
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
    // Candidate application notification sent to HR team (single delivery, no duplicate CC)
    $careers_addr = get_careers_email();
    $applicant_reply = !empty($data['email']) ? $data['email'] : $careers_addr;
    return send_notification_email($careers_addr, $subject, $body, SITE_NAME . ' Careers', $applicant_reply, $careers_addr, null);
}

// ── Slug Generation ────────────────────────────────────────

/**
 * Send a branded auto-acknowledgement email to a contact form submitter.
 */
function send_contact_acknowledgement(array $data): bool {
    $contact_email = get_contact_email();
    $subject = 'Inquiry Confirmation: Vortexsoft Innovations Private Limited';
    $body = "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
      <meta charset='UTF-8'>
      <meta name='viewport' content='width=device-width, initial-scale=1.0'>
      <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 24px 16px; color: #1e293b; }
        .wrapper { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .header { background: #080B1A; padding: 30px; text-align: center; border-bottom: 3px solid #CC2228; }
        .header h1 { color: #ffffff; margin: 0; font-size: 20px; font-weight: 700; }
        .header p { color: rgba(255,255,255,0.85); margin: 6px 0 0; font-size: 13.5px; }
        .content { padding: 30px; line-height: 1.7; font-size: 14.5px; color: #334155; }
        .summary-card { background: #f8faff; border-left: 4px solid #1C2280; padding: 16px 20px; border-radius: 0 8px 8px 0; margin: 20px 0; }
        .footer { background: #f8fafc; padding: 22px 30px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; line-height: 1.6; }
      </style>
    </head>
    <body>
      <div class='wrapper'>
        <div class='header'>
          <h1>Inquiry Received</h1>
          <p>Vortexsoft Innovations Private Limited</p>
        </div>
        <div class='content'>
          <p>Dear <strong>" . htmlspecialchars($data['name']) . "</strong>,</p>
          <p>Thank you for reaching out to <strong>Vortexsoft Innovations Private Limited</strong>. We have received your inquiry regarding <strong>" . htmlspecialchars($data['service'] ?? 'Enterprise Solutions') . "</strong>.</p>
          <p>Our solution consulting team is reviewing your message and will get back to you within <strong>24 business hours</strong>.</p>
          <div class='summary-card'>
            <p style='margin:0 0 6px;font-weight:700;color:#1C2280;'>Inquiry Summary:</p>
            <p style='margin:0;font-size:13.5px;'><strong>Service:</strong> " . htmlspecialchars($data['service'] ?? 'General Inquiry') . "</p>
            <p style='margin:6px 0 0;font-size:13.5px;color:#475569;'>" . nl2br(htmlspecialchars(mb_strimwidth($data['message'] ?? '', 0, 300, '...'))) . "</p>
          </div>
          <p>For urgent requirements or executive consultations, you may also connect directly via:</p>
          <p style='margin:8px 0;'>&bull; <strong>Direct / WhatsApp:</strong> <a href='tel:" . str_replace(['-',' '], '', PHONE_INDIA) . "' style='color:#1C2280;font-weight:600;'>" . PHONE_INDIA . "</a> &bull; <strong>Landline:</strong> <a href='tel:" . str_replace(['-',' '], '', PHONE_LANDLINE) . "' style='color:#1C2280;font-weight:600;'>" . PHONE_LANDLINE . "</a><br>&bull; <strong>HR &amp; Careers Desk:</strong> <a href='tel:" . str_replace(['-',' '], '', PHONE_HR) . "' style='color:#1C2280;font-weight:600;'>" . PHONE_HR . "</a><br>&bull; <strong>Official Email:</strong> <a href='mailto:" . htmlspecialchars($contact_email) . "' style='color:#1C2280;font-weight:600;'>" . htmlspecialchars($contact_email) . "</a></p>
          <p style='margin-top:24px;'>Best regards,<br><strong>Enterprise Solutions Team</strong><br><span style='color:#CC2228;font-weight:600;'>Vortexsoft Innovations Private Limited</span></p>
        </div>
        <div class='footer'>
          <p style='margin:0 0 4px;'><strong>Vortexsoft Innovations Private Limited</strong></p>
          <p style='margin:0 0 4px;'>Corporate HQ: Pune, Maharashtra, India &bull; Delivery Center: Bengaluru, Karnataka, India</p>
          <p style='margin:0;'><a href='" . SITE_URL . "' style='color:#1C2280;text-decoration:none;font-weight:600;'>" . SITE_DOMAIN . "</a> &bull; Direct: " . PHONE_INDIA . " &bull; Landline: " . PHONE_LANDLINE . " &bull; HR: " . PHONE_HR . "</p>
        </div>
      </div>
    </body>
    </html>";
    return send_notification_email($data['email'], $subject, $body, EMAIL_FROM_NAME, $contact_email, $contact_email, null);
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
        <strong>Vortexsoft Innovations Private Limited</strong> (widely known as <strong>Vortexsoft</strong>, <strong>Vortex Innovations</strong>, <strong>Vortex Soft</strong>, or <strong>Vortex</strong>) is a <strong>CMMI Level 3 appraised</strong>, <strong>ISO 27001:2013 certified</strong>, <strong>ISO 9001:2015 accredited</strong>, and <strong>HIPAA-compliant</strong> global IT, artificial intelligence, and Business Process Outsourcing (BPO) company founded in 2020. Headquartered in <strong>Pune, Maharashtra</strong>, with delivery centers in <strong>Bengaluru (HSR Layout)</strong> and <strong>Quezon City, Metro Manila (Philippines)</strong>, plus a U.S. corporate entity in <strong>Sheridan, Wyoming</strong>, Vortexsoft operates dedicated offshore development centers and managed operational pods across 75+ core verticals for 150+ international enterprise clients.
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
        <span><i class="fas fa-map-marker-alt text-danger me-1"></i> Pune Global HQ, Bengaluru, Quezon City (Philippines) &amp; Wyoming (USA)</span>
      </div>
    </div>';
}

function verify_csrf(?string $token = null): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? $_GET['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    }
    return hash_equals($_SESSION['csrf_token'] ?? '', (string)$token);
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
// ── Get System Setting (File-cached public settings, 0ms DB overhead) ──
function get_system_setting(string $key, string $default = ''): string {
    static $settings_cache = null;
    static $db_loaded = false;
    $is_secret = str_contains($key, 'api_key');

    if ($settings_cache === null) {
        $settings_cache = [];
        $cache_file = __DIR__ . '/../config/settings_cache.json';
        if (file_exists($cache_file) && (time() - @filemtime($cache_file) < 3600)) {
            $cached = @json_decode((string)@file_get_contents($cache_file), true);
            if (is_array($cached)) {
                $settings_cache = $cached;
            }
        }
    }

    if (!$db_loaded && ($is_secret || !array_key_exists($key, $settings_cache))) {
        if ($is_secret || empty($settings_cache)) {
            $db_loaded = true;
            $db = getDB();
            if ($db) {
                try {
                    $rows = $db->query("SELECT setting_key, setting_value FROM system_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
                    if (is_array($rows)) {
                        $settings_cache = $rows;
                        $public_only = array_filter(
                            $rows,
                            fn($k) => !str_contains((string)$k, 'api_key'),
                            ARRAY_FILTER_USE_KEY
                        );
                        @file_put_contents(__DIR__ . '/../config/settings_cache.json', json_encode($public_only), LOCK_EX);
                    }
                } catch (Throwable $e) {}
            }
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

/**
 * Ensure Job #31 (Cloud Systems Administrator - Linux, Windows & AWS) is seeded once.
 */
function ensure_job_31_seeded(PDO $db): void {
    static $done = false;
    if ($done) return;
    $done = true;

    try {
        $flag = $db->query("SELECT setting_value FROM system_settings WHERE setting_key = 'migration_job_31_seeded' LIMIT 1")->fetchColumn();
        if ($flag === '1') return;

        // Ensure is_client_hiring column exists
        try {
            $db->query("SELECT is_client_hiring FROM jobs LIMIT 0");
        } catch (Throwable $t) {
            try { $db->exec("ALTER TABLE `jobs` ADD COLUMN `is_client_hiring` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_urgent`"); } catch (Throwable $ignore) {}
        }

        $title = 'Cloud Systems Administrator (Linux, Windows & AWS)';
        $exists = $db->prepare("SELECT id FROM jobs WHERE title = ? LIMIT 1");
        $exists->execute([$title]);
        if (!$exists->fetchColumn()) {
            $desc = "Positions Open: 3 Resources | Experience Level: 2–4 Years | Employment Type: Full-Time\n\n"
                . "Role Summary:\n"
                . "We are seeking a hands-on Cloud Systems Administrator to manage, secure, and maintain our hybrid and cloud server infrastructure. You will be responsible for day-to-day Linux and Windows Server administration, Vulnerability Assessment (VA) remediation, OS patching, and managing underlying AWS infrastructure.\n\n"
                . "Key Responsibilities:\n"
                . "• OS Administration: Provision, configure, and maintain Linux (RHEL, Ubuntu, CentOS) and Windows Server (2019/2022/2025) environments across on-premises and AWS cloud instances.\n"
                . "• Vulnerability Assessment (VA) Remediation: Analyze security scan reports (e.g., Qualys, Nessus, AWS Inspector) and execute timely remediation through OS patching, registry/kernel hardening, and configuration updates.\n"
                . "• Package & Configuration Management: Handle end-to-end software package installations, dependency management, service configurations, and system upgrades using tools like Yum/DNF, APT, PowerShell, and Ansible.\n"
                . "• AWS Infrastructure Support: Manage and monitor AWS compute and storage resources (EC2, EBS, S3, AMI lifecycle management) and utilize AWS Systems Manager (SSM) for fleet patching and remote administration.\n"
                . "• System Health & Performance: Monitor server uptime, CPU/memory utilization, disk I/O, and system logs; troubleshoot OS-level bottlenecks, boot failures, and permission issues.\n"
                . "• Access & Security Compliance: Administer local and domain user access (Active Directory, Group Policy, SSH keys, sudoers) and enforce CIS benchmarks and internal security policies.\n\n"
                . "Required Skills & Qualifications:\n"
                . "• 2–4 years of proven experience in Linux and Windows Server system administration.\n"
                . "• Strong hands-on experience executing VA remediation, OS hardening, and monthly patch cycles in production environments.\n"
                . "• Proficiency in package management, service configuration, file systems (LVM, NTFS), and troubleshooting network/OS issues (DNS, DHCP, TCP/IP, SSL/TLS certificates).\n"
                . "• Working knowledge of AWS (EC2, S3, IAM, VPC basics, CloudWatch, and AWS Systems Manager).\n"
                . "• Scripting proficiency in Bash and/or PowerShell to automate routine administrative and patching tasks.\n\n"
                . "Good to Have:\n"
                . "• Experience with configuration management tools (Ansible, Puppet, or Chef) and relevant certifications (RHCSA, MCSA, or AWS Certified SysOps Administrator).";

            $skills = 'Linux (RHEL, Ubuntu, CentOS), Windows Server (2019/2022/2025), AWS (EC2, EBS, S3, IAM, VPC, CloudWatch, SSM), VA Remediation (Qualys, Nessus, AWS Inspector), OS Patching, Yum/DNF, APT, Bash, PowerShell, Ansible, Active Directory, CIS Benchmarks';

            // Try explicit ID 31 first if free so careers.php?job=31 links work directly
            $id31Taken = $db->query("SELECT id FROM jobs WHERE id = 31 LIMIT 1")->fetchColumn();
            if ($id31Taken) {
                $stmt = $db->prepare("INSERT INTO jobs (title, department, type, location, experience_range, skills_json, description, is_urgent, is_client_hiring, is_active, sort_order) VALUES (?, 'IT & Software', 'Full Time', 'Pune / Bengaluru / Chennai', '2–4 Years', ?, ?, 1, 1, 1, 0)");
                $stmt->execute([$title, $skills, $desc]);
            } else {
                $stmt = $db->prepare("INSERT INTO jobs (id, title, department, type, location, experience_range, skills_json, description, is_urgent, is_client_hiring, is_active, sort_order) VALUES (31, ?, 'IT & Software', 'Full Time', 'Pune / Bengaluru / Chennai', '2–4 Years', ?, ?, 1, 1, 1, 0)");
                $stmt->execute([$title, $skills, $desc]);
            }
        }

        $db->exec("CREATE TABLE IF NOT EXISTS `system_settings` (`setting_key` VARCHAR(100) PRIMARY KEY, `setting_value` TEXT, `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
        $db->prepare("REPLACE INTO system_settings (setting_key, setting_value) VALUES ('migration_job_31_seeded', '1')")->execute();
        @unlink(__DIR__ . '/../config/jobs_cache.json');
        @unlink(__DIR__ . '/../config/settings_cache.json');
    } catch (Throwable $e) {
        error_log('ensure_job_31_seeded error: ' . $e->getMessage());
    }
}
