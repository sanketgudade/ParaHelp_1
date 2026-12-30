<?php
/**
 * ParaHelp — Centralized Configuration, Security Headers, Session & CSRF Helpers.
 * No credentials are hardcoded in this file; values are loaded from environment or local .env.
 */

if (!defined('PARAHELP_CONFIG_LOADED')) {
    define('PARAHELP_CONFIG_LOADED', true);

    // Never expose internal PHP stack traces or credentials in HTTP responses
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    mysqli_report(MYSQLI_REPORT_OFF);

    /**
     * Minimal zero-dependency .env loader.
     */
    function parahelp_load_env(string $envPath): void
    {
        if (!is_readable($envPath)) {
            return;
        }
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || strpos($trimmed, '=') === false) {
                continue;
            }
            [$key, $value] = explode('=', $trimmed, 2);
            $key = trim($key);
            $value = trim($value);
            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }
            if ($key !== '' && getenv($key) === false) {
                putenv($key . '=' . $value);
                $_ENV[$key] = $value;
            }
        }
    }

    parahelp_load_env(__DIR__ . '/.env');

    function parahelp_env(string $key, string $default = ''): string
    {
        $val = getenv($key);
        return ($val !== false) ? $val : $default;
    }

    function parahelp_send_security_headers(): void
    {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    }

    function parahelp_start_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    function parahelp_db_connect(?string $dbName = null): ?mysqli
    {
        $host = parahelp_env('PARAHELP_DB_HOST', 'localhost');
        $user = parahelp_env('PARAHELP_DB_USER', 'root');
        $pass = parahelp_env('PARAHELP_DB_PASS', '');
        $name = $dbName ?? parahelp_env('PARAHELP_DB_NAME', 'parahelp101');

        $conn = @new mysqli($host, $user, $pass, $name);
        if ($conn->connect_error) {
            error_log('ParaHelp DB connection failed for database "' . $name . '".');
            return null;
        }
        $conn->set_charset('utf8mb4');
        return $conn;
    }

    function parahelp_csrf_token(): string
    {
        parahelp_start_session();
        if (empty($_SESSION['parahelp_csrf'])) {
            $_SESSION['parahelp_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['parahelp_csrf'];
    }

    function parahelp_verify_csrf(?string $token): bool
    {
        parahelp_start_session();
        if (empty($_SESSION['parahelp_csrf']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['parahelp_csrf'], $token);
    }

    /**
     * Simple session-backed login rate limiter (5 attempts per 5 minutes).
     */
    function parahelp_is_rate_limited(string $bucket = 'login', int $maxAttempts = 5, int $windowSec = 300): bool
    {
        parahelp_start_session();
        $now = time();
        $attempts = $_SESSION['rate_' . $bucket] ?? [];
        $attempts = array_values(array_filter($attempts, fn($t) => ($now - $t) < $windowSec));
        $_SESSION['rate_' . $bucket] = $attempts;
        return count($attempts) >= $maxAttempts;
    }

    function parahelp_record_attempt(string $bucket = 'login'): void
    {
        parahelp_start_session();
        $attempts = $_SESSION['rate_' . $bucket] ?? [];
        $attempts[] = time();
        $_SESSION['rate_' . $bucket] = $attempts;
    }

    function parahelp_reset_attempts(string $bucket = 'login'): void
    {
        parahelp_start_session();
        unset($_SESSION['rate_' . $bucket]);
    }
}
