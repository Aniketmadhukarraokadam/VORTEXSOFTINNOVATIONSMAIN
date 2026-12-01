<?php
/**
 * Vortexsoft Innovations — MySQL Database Connection (PDO)
 * Hostinger: u696371114_vortexsoftcom
 *
 * Credentials can be loaded from .env or default to production values.
 */

// ── Robust .env loader ──────────────────────────────────────
$_env = [];
$_possible_env_files = [
    __DIR__ . '/.env',
    dirname(__DIR__) . '/.env',
    dirname(__DIR__) . '/config/.env'
];

foreach ($_possible_env_files as $_env_file) {
    if (file_exists($_env_file)) {
        // First try parse_ini_file
        $parsed = @parse_ini_file($_env_file, false, INI_SCANNER_RAW);
        if (is_array($parsed) && !empty($parsed)) {
            $_env = array_merge($_env, $parsed);
        } else {
            // Line by line fallback
            $lines = @file($_env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines) {
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || $line[0] === '#') continue;
                    if (strpos($line, '=') !== false) {
                        list($k, $v) = explode('=', $line, 2);
                        $_env[trim($k)] = trim($v, " \t\n\r\0\x0B\"'");
                    }
                }
            }
        }
    }
}
unset($_possible_env_files, $_env_file);

define('DB_HOST',    !empty($_env['DB_HOST']) ? $_env['DB_HOST'] : 'localhost');
define('DB_NAME',    !empty($_env['DB_NAME']) ? $_env['DB_NAME'] : 'u696371114_vortexsoftcom');
$_db_user = !empty($_env['DB_USER']) ? $_env['DB_USER'] : 'u696371114_Vortexsoftcom';
if (strtolower($_db_user) === 'u696371114_vortexsoftcom') { $_db_user = 'u696371114_Vortexsoftcom'; }
define('DB_USER',    $_db_user);
define('DB_PASS',    !empty($_env['DB_PASS']) ? $_env['DB_PASS'] : (getenv('DB_PASS') ?: ''));
define('DB_CHARSET', 'utf8mb4');
$adminSeedPass = !empty($_env['ADMIN_DEFAULT_PASSWORD']) ? $_env['ADMIN_DEFAULT_PASSWORD'] : '';
$adminSeedEmail = !empty($_env['ADMIN_DEFAULT_EMAIL']) ? $_env['ADMIN_DEFAULT_EMAIL'] : 'admin@vortexsoftinnovations.in';
unset($_env, $_db_user);

function getDB(): ?PDO {
    static $pdo = null;
    static $tables_checked = false;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        if (defined('PDO::MYSQL_ATTR_INIT_COMMAND')) {
            $options[PDO::MYSQL_ATTR_INIT_COMMAND] = "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci";
        }
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (Throwable $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            return null;
        }
    }

    if ($pdo && !$tables_checked) {
        $tables_checked = true;
        ensure_schema_migrations($pdo);
        if (defined('AUTO_INSTALL_TABLES') && AUTO_INSTALL_TABLES) {
            try {
                $check = $pdo->query("SELECT 1 FROM contact_inquiries LIMIT 1");
            } catch (Throwable $t) {
                ensure_core_database_tables($pdo);
            }
        }
    }

    return $pdo;
}

function ensure_schema_migrations(PDO $db): void {
    static $migrated = false;
    if ($migrated) return;
    $migrated = true;

    try {
        // Fast 0-row verification: if columns exist, returns instantly without transferring data
        $db->query("SELECT current_location, preferred_location, age, heard_about FROM job_applications LIMIT 0");
    } catch (Throwable $t) {
        // One or more columns are missing; execute self-healing schema migrations
        $migrations = [
            "ALTER TABLE `job_applications` ADD COLUMN `current_location` VARCHAR(120) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `preferred_location` VARCHAR(120) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `age` INT UNSIGNED DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `heard_about` VARCHAR(150) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `consent_given` TINYINT(1) NOT NULL DEFAULT 1",
            "ALTER TABLE `job_applications` ADD COLUMN `consent_timestamp` DATETIME DEFAULT CURRENT_TIMESTAMP",
            "ALTER TABLE `job_applications` ADD COLUMN `expected_ctc` VARCHAR(60) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `current_company` VARCHAR(120) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `notice_period` VARCHAR(60) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `linkedin_url` VARCHAR(300) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `portfolio_url` VARCHAR(300) DEFAULT NULL"
        ];
        foreach ($migrations as $sql) {
            try { $db->exec($sql); } catch (Throwable $ignore) {}
        }
    }

    try {
        $db->query("SELECT is_client_hiring FROM jobs LIMIT 0");
    } catch (Throwable $t) {
        try {
            $db->exec("ALTER TABLE `jobs` ADD COLUMN `is_client_hiring` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_urgent`");
        } catch (Throwable $ignore) {}
    }
}

function ensure_core_database_tables(PDO $db): void {
    $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
    
    if ($driver === 'mysql') {
        $queries = [
            "SET NAMES utf8mb4;",
            "CREATE TABLE IF NOT EXISTS `contact_inquiries` (
              `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `name`         VARCHAR(120) NOT NULL,
              `email`        VARCHAR(180) NOT NULL,
              `phone`        VARCHAR(30)  DEFAULT NULL,
              `service`      VARCHAR(120) DEFAULT 'General Inquiry',
              `company`      VARCHAR(120) DEFAULT NULL,
              `message`      TEXT         NOT NULL,
              `ip_address`   VARCHAR(45)  DEFAULT NULL,
              `user_agent`   VARCHAR(255) DEFAULT NULL,
              `source_page`  VARCHAR(255) DEFAULT NULL,
              `is_read`      TINYINT(1)   NOT NULL DEFAULT 0,
              `is_replied`   TINYINT(1)   NOT NULL DEFAULT 0,
              `notes`        TEXT         DEFAULT NULL,
              `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              INDEX `idx_email`      (`email`),
              INDEX `idx_is_read`    (`is_read`),
              INDEX `idx_created_at` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `job_applications` (
              `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
              `job_title`       VARCHAR(200)  NOT NULL,
              `department`      VARCHAR(100)  DEFAULT NULL,
              `applicant_name`  VARCHAR(120)  NOT NULL,
              `email`           VARCHAR(180)  NOT NULL,
              `phone`           VARCHAR(30)   DEFAULT NULL,
              `current_location`VARCHAR(120)  DEFAULT NULL,
              `preferred_location`VARCHAR(120) DEFAULT NULL,
              `age`             INT UNSIGNED  DEFAULT NULL,
              `heard_about`     VARCHAR(150)  DEFAULT NULL,
              `experience_years`DECIMAL(4,1)  DEFAULT NULL,
              `current_company` VARCHAR(120)  DEFAULT NULL,
              `notice_period`   VARCHAR(60)   DEFAULT NULL,
              `expected_ctc`    VARCHAR(60)   DEFAULT NULL,
              `resume_filename` VARCHAR(255)  DEFAULT NULL,
              `resume_path`     VARCHAR(500)  DEFAULT NULL,
              `cover_letter`    TEXT          DEFAULT NULL,
              `linkedin_url`    VARCHAR(300)  DEFAULT NULL,
              `portfolio_url`   VARCHAR(300)  DEFAULT NULL,
              `ip_address`      VARCHAR(45)   DEFAULT NULL,
              `status`          ENUM('new','reviewed','shortlisted','interview','offered','rejected','withdrawn')
                                              NOT NULL DEFAULT 'new',
              `admin_notes`     TEXT          DEFAULT NULL,
              `consent_given`   TINYINT(1)    NOT NULL DEFAULT 1,
              `consent_timestamp` DATETIME    DEFAULT NULL,
              `created_at`      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at`      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              INDEX `idx_email`      (`email`),
              INDEX `idx_status`     (`status`),
              INDEX `idx_job_title`  (`job_title`),
              INDEX `idx_created_at` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `jobs` (
              `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `title`            VARCHAR(200) NOT NULL,
              `department`       VARCHAR(100) NOT NULL,
              `type`             VARCHAR(50)  NOT NULL DEFAULT 'Full Time',
              `location`         VARCHAR(150) NOT NULL,
              `experience_range` VARCHAR(50)  DEFAULT NULL,
              `skills_json`      TEXT         DEFAULT NULL,
              `description`      TEXT         NOT NULL,
              `is_urgent`        TINYINT(1)   NOT NULL DEFAULT 0,
              `is_client_hiring` TINYINT(1)   NOT NULL DEFAULT 0,
              `is_active`        TINYINT(1)   NOT NULL DEFAULT 1,
              `sort_order`       INT          NOT NULL DEFAULT 0,
              `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              INDEX `idx_is_active`  (`is_active`),
              INDEX `idx_department` (`department`),
              INDEX `idx_sort_order` (`sort_order`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `blog_posts` (
              `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `title`        VARCHAR(300) NOT NULL,
              `slug`         VARCHAR(320) NOT NULL,
              `excerpt`      VARCHAR(500) DEFAULT NULL,
              `content`      LONGTEXT     NOT NULL,
              `author`       VARCHAR(100) NOT NULL DEFAULT 'Vortexsoft Team',
              `author_role`  VARCHAR(100) DEFAULT NULL,
              `cover_image`  VARCHAR(500) DEFAULT NULL,
              `category`     VARCHAR(100) NOT NULL DEFAULT 'General',
              `tags`         VARCHAR(500) DEFAULT NULL,
              `meta_title`   VARCHAR(300) DEFAULT NULL,
              `meta_desc`    VARCHAR(500) DEFAULT NULL,
              `views`        INT UNSIGNED NOT NULL DEFAULT 0,
              `is_published` TINYINT(1)   NOT NULL DEFAULT 0,
              `is_featured`  TINYINT(1)   NOT NULL DEFAULT 0,
              `published_at` DATETIME     DEFAULT NULL,
              `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uk_slug`         (`slug`),
              INDEX `idx_category`         (`category`),
              INDEX `idx_is_published`     (`is_published`),
              INDEX `idx_published_at`     (`published_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
              `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `email`          VARCHAR(180) NOT NULL,
              `name`           VARCHAR(120) DEFAULT NULL,
              `ip_address`     VARCHAR(45)  DEFAULT NULL,
              `is_active`      TINYINT(1)   NOT NULL DEFAULT 1,
              `unsubscribe_token` VARCHAR(64) DEFAULT NULL,
              `subscribed_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `unsubscribed_at`DATETIME     DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uk_email` (`email`),
              INDEX `idx_is_active` (`is_active`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `admin_users` (
              `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `username`     VARCHAR(60)  NOT NULL,
              `password_hash`VARCHAR(255) NOT NULL,
              `email`        VARCHAR(180) NOT NULL,
              `full_name`    VARCHAR(120) DEFAULT NULL,
              `role`         ENUM('super_admin','admin','viewer') NOT NULL DEFAULT 'admin',
              `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
              `last_login`   DATETIME     DEFAULT NULL,
              `login_count`  INT UNSIGNED NOT NULL DEFAULT 0,
              `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uk_username` (`username`),
              UNIQUE KEY `uk_email`    (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `ai_generation_logs` (
              `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `topic`          VARCHAR(255) NOT NULL,
              `target_keyword` VARCHAR(255) NOT NULL,
              `provider`       VARCHAR(50)  NOT NULL,
              `model`          VARCHAR(100) NOT NULL,
              `latency_ms`     INT UNSIGNED NOT NULL DEFAULT 0,
              `status`         VARCHAR(50)  NOT NULL DEFAULT 'success',
              `error_message`  TEXT         DEFAULT NULL,
              `created_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              INDEX `idx_provider`   (`provider`),
              INDEX `idx_status`     (`status`),
              INDEX `idx_created_at` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `email_accounts` (
              `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `email_address`     VARCHAR(180) NOT NULL,
              `display_name`      VARCHAR(120) DEFAULT 'Vortexsoft Innovations Private Limited',
              `provider`          VARCHAR(60)  DEFAULT 'Hostinger / Custom SMTP',
              `smtp_host`         VARCHAR(180) DEFAULT 'smtp.hostinger.com',
              `smtp_port`         INT UNSIGNED DEFAULT 465,
              `smtp_encryption`   VARCHAR(10)  DEFAULT 'ssl',
              `smtp_username`     VARCHAR(180) DEFAULT NULL,
              `smtp_password_enc` TEXT         DEFAULT NULL,
              `imap_host`         VARCHAR(180) DEFAULT 'imap.hostinger.com',
              `imap_port`         INT UNSIGNED DEFAULT 993,
              `imap_encryption`   VARCHAR(10)  DEFAULT 'ssl',
              `imap_username`     VARCHAR(180) DEFAULT NULL,
              `imap_password_enc` TEXT         DEFAULT NULL,
              `is_active`         TINYINT(1)   NOT NULL DEFAULT 1,
              `is_default`        TINYINT(1)   NOT NULL DEFAULT 0,
              `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uk_email` (`email_address`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `email_logs` (
              `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `account_id`    INT UNSIGNED DEFAULT NULL,
              `type`          ENUM('outgoing','incoming') NOT NULL DEFAULT 'outgoing',
              `sender`        VARCHAR(180) NOT NULL,
              `recipient`     VARCHAR(180) NOT NULL,
              `subject`       VARCHAR(255) NOT NULL,
              `body_html`     MEDIUMTEXT   DEFAULT NULL,
              `status`        ENUM('queued','sending','sent','failed','bounced') NOT NULL DEFAULT 'sent',
              `error_message` TEXT         DEFAULT NULL,
              `retry_count`   INT UNSIGNED NOT NULL DEFAULT 0,
              `last_retry_at` DATETIME     DEFAULT NULL,
              `related_type`  VARCHAR(50)  DEFAULT NULL,
              `related_id`    INT UNSIGNED DEFAULT NULL,
              `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              INDEX `idx_status` (`status`),
              INDEX `idx_type`   (`type`),
              INDEX `idx_created` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;",
            
            "CREATE TABLE IF NOT EXISTS `email_templates` (
              `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `template_key`   VARCHAR(80)  NOT NULL,
              `name`           VARCHAR(120) NOT NULL,
              `subject`        VARCHAR(255) NOT NULL,
              `body_html`      MEDIUMTEXT   NOT NULL,
              `variables_json` TEXT         DEFAULT NULL,
              `updated_at`     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uk_template_key` (`template_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;"
        ];

        foreach ($queries as $q) {
            try { $db->exec($q); } catch (Throwable $t) {}
        }

        // Schema migrations for existing tables
        $appMigrations = [
            "ALTER TABLE `job_applications` ADD COLUMN `preferred_location` VARCHAR(120) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `age` INT UNSIGNED DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `heard_about` VARCHAR(150) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `consent_given` TINYINT(1) NOT NULL DEFAULT 1",
            "ALTER TABLE `job_applications` ADD COLUMN `consent_timestamp` DATETIME DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `expected_ctc` VARCHAR(60) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `current_company` VARCHAR(120) DEFAULT NULL",
            "ALTER TABLE `job_applications` ADD COLUMN `linkedin_url` VARCHAR(300) DEFAULT NULL"
        ];
        foreach ($appMigrations as $m) {
            try { $db->exec($m); } catch (Throwable $t) {}
        }

        try {
            $adminCount = (int)$db->query("SELECT COUNT(*) FROM `admin_users`")->fetchColumn();
            if ($adminCount === 0 && !empty($adminSeedPass)) {
                $pHash = password_hash($adminSeedPass, PASSWORD_BCRYPT, ['cost' => 12]);
                $stmt = $db->prepare("INSERT INTO `admin_users` (`username`, `password_hash`, `email`, `full_name`, `role`, `is_active`) VALUES
                    (:email, :pHash, :email, 'Administrator', 'super_admin', 1)");
                $stmt->execute([':email' => $adminSeedEmail, ':pHash' => $pHash]);
            }
        } catch (Throwable $t) {}
    }
}
