<?php
declare(strict_types=1);

/**
 * Admin Authentication Configuration
 * The school project requires ONLY ONE database table (`contact_messages`).
 * Administrator credentials are NEVER hardcoded in this tracked file.
 *
 * Credentials are loaded in priority order from:
 *   1. Private file outside the public web root (`portfolio_admin_config.php`)
 *   2. Private gitignored local file (`config/admin.local.php`) — also generated
 *      during deployment from GitHub Actions Secrets (`ADMIN_USERNAME`, `ADMIN_PASSWORD_HASH`)
 *   3. Server environment variables (`PORTFOLIO_ADMIN_USER`, `PORTFOLIO_ADMIN_HASH`)
 *
 * To generate a new bcrypt password hash via CLI, run:
 *   php -r "echo password_hash('your_new_password', PASSWORD_DEFAULT);"
 */

if (basename($_SERVER['PHP_SELF'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}

$adminConfig = [];

// 1. Optional private file outside the public web root
$externalAdminConfigPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'portfolio_admin_config.php';
// 2. Private gitignored local file (or generated at deploy time from GitHub Secrets)
$localAdminConfigPath = __DIR__ . DIRECTORY_SEPARATOR . 'admin.local.php';

if (is_file($externalAdminConfigPath) && is_readable($externalAdminConfigPath)) {
    $loadedAdmin = include $externalAdminConfigPath;
    if (is_array($loadedAdmin)) {
        $adminConfig = $loadedAdmin;
    }
} elseif (is_file($localAdminConfigPath) && is_readable($localAdminConfigPath)) {
    $loadedAdmin = include $localAdminConfigPath;
    if (is_array($loadedAdmin)) {
        $adminConfig = $loadedAdmin;
    }
}

define(
    'ADMIN_USERNAME',
    (string)($adminConfig['ADMIN_USERNAME'] ?? getenv('PORTFOLIO_ADMIN_USER') ?: '')
);

// Bcrypt hash generated via password_hash(..., PASSWORD_DEFAULT)
define(
    'ADMIN_PASSWORD_HASH',
    (string)($adminConfig['ADMIN_PASSWORD_HASH'] ?? getenv('PORTFOLIO_ADMIN_HASH') ?: '')
);

// Basic Login Attempt Rate-Limiting Settings
define('ADMIN_MAX_LOGIN_ATTEMPTS', 5);
define('ADMIN_LOCKOUT_SECONDS', 300); // 5 minutes lockout after 5 failed attempts
