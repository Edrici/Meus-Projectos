<?php

/**
 * Security utility class for handling common security functions
 * across the LIBEA school management system
 */
class Security {
    /**
     * Generates a CSRF token and stores it in the session
     * @return string The generated token
     */
    public static function generateCSRFToken() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Validates a CSRF token against the one stored in session
     * @param string $token The token to validate
     * @return bool True if valid, false otherwise
     */
    public static function validateCSRFToken($token) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token']) || !isset($token)) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Regenerates the CSRF token
     */
    public static function regenerateCSRFToken() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Sanitizes input to prevent XSS
     * @param string $input The input to sanitize
     * @return string The sanitized input
     */
    public static function sanitizeInput($input) {
        return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Securely terminates a user session
     */
    public static function terminateSession() {
        // Clear cookies
        if (isset($_COOKIE['uid']) && isset($_COOKIE['bid'])) {
            $uid = $_COOKIE['uid'];
            
            // Delete the session from the database
            $conn = buscaConexao();
            $stmt = $conn->prepare("DELETE FROM seguranca WHERE uid = ?");
            $stmt->bind_param("i", $uid);
            $stmt->execute();
            $stmt->close();
            
            // Unset cookies with secure parameters
            $secure = isset($_SERVER['HTTPS']);
            $httponly = true;
            
            setcookie("uid", "", [
                'expires' => time() - 3600,
                'path' => '/',
                'secure' => $secure,
                'httponly' => $httponly,
                'samesite' => 'Lax'
            ]);
            
            setcookie("bid", "", [
                'expires' => time() - 3600,
                'path' => '/',
                'secure' => $secure,
                'httponly' => $httponly,
                'samesite' => 'Lax'
            ]);
        }
        
        // If using sessions, destroy the session
        if (session_status() == PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
            session_write_close();
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000,
                    $params["path"], $params["domain"],
                    $params["secure"], $params["httponly"]
                );
            }
        }
    }
    
    /**
     * Set security headers to prevent common attacks
     */
    public static function setSecurityHeaders() {
        // Prevent clickjacking
        header('X-Frame-Options: DENY');
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        // Enable XSS protection in browsers
        header('X-XSS-Protection: 1; mode=block');
        // Restrict site access in referrer header
        header('Referrer-Policy: strict-origin-when-cross-origin');
        // Basic Content Security Policy (should be customized based on needs)
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;");
    }
    
    /**
     * Validates that a request is HTTPS
     * @return bool True if HTTPS, false otherwise
     */
    public static function isSecureConnection() {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
            || $_SERVER['SERVER_PORT'] == 443;
    }
    
    /**
     * Logs a security event
     * @param string $event The event to log
     * @param array $details Additional details
     */
    public static function logSecurityEvent($event, $details = []) {
        $timestamp = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        $log = "[$timestamp] $event - IP: $ip - UA: $userAgent";
        
        if (!empty($details)) {
            $log .= " - Details: " . json_encode($details);
        }
        
        // Logs to file - ensure the log directory is secure and has proper permissions
        $logFile = __DIR__ . '/../logs/security.log';
        $logDir = dirname($logFile);
        
        if (!file_exists($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logFile, $log . PHP_EOL, FILE_APPEND);
    }
}
?>
