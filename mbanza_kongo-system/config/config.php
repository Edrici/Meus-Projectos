<?php
// ============================================================
//  config/config.php
//  Configurações globais do sistema
// ============================================================

// ── Ambiente ────────────────────────────────────────────────
define('APP_ENV',     'development'); // 'production' em produção
define('APP_NAME',    'Mercado Mbanza Kongo');
define('APP_VERSION', '1.0.0');

if (php_sapi_name() === 'cli' || empty($_SERVER['HTTP_HOST'])) {
    define('BASE_URL', 'http://localhost/mercado_mk/public');
} else {
    $https = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
          || ($_SERVER['SERVER_PORT'] ?? '') === '443';
    $scheme = $https ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'];
    $base   = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base   = $base === '/' ? '' : rtrim($base, '/');
    define('BASE_URL', $scheme . '://' . $host . $base);
}

// ── Base de Dados ────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'mercado_mk');
define('DB_USER',    'root');          // ← alterar em produção
define('DB_PASS',    '');              // ← alterar em produção
define('DB_CHARSET', 'utf8mb4');

// ── Segurança ────────────────────────────────────────────────
define('SESSION_NAME',    'mmk_session');
define('SESSION_LIFETIME', 28800);     // 8 horas em segundos
define('CSRF_TOKEN_NAME', 'mmk_csrf');
define('PASSWORD_COST',   12);         // bcrypt cost factor

// ── Caminhos ────────────────────────────────────────────────
define('ROOT_PATH',    dirname(__DIR__));
define('VIEWS_PATH',   ROOT_PATH . '/views');
define('UPLOADS_PATH', ROOT_PATH . '/assets/uploads');
define('UPLOADS_URL',  BASE_URL  . '/assets/uploads');

// ── Uploads ──────────────────────────────────────────────────
define('MAX_UPLOAD_SIZE',  5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMG_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

// ── Negócio ──────────────────────────────────────────────────
define('TAXA_PADRAO',    500.00);   // Kz — taxa mensal padrão
define('DIAS_ATRASADO',  3);         // dias até estado "atrasado"
define('DIAS_CRITICO',   7);         // dias até estado "crítico"
define('PREFIXO_QR',     'MMK');

// ── Error handling ───────────────────────────────────────────
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ROOT_PATH . '/logs/app_errors.log');
}
