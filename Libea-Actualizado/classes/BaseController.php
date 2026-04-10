<?php

/**
 * Base controller class for standardizing action handling
 * throughout the LIBEA school management system
 */
class BaseController {
    /**
     * Standard response format
     */
    protected $response = [
        "estado" => "erro",
        "texto" => "Ocorreu um erro",
        "data" => null
    ];
    
    /**
     * Database connection
     */
    protected $conn;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->conn = buscaConexao();
        
        // Verify CSRF token for POST requests
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$this->verifyCSRF()) {
            $this->response["texto"] = "Erro de validação do formulário. Por favor, tente novamente.";
            $this->outputResponse();
            exit;
        }
    }
    
    /**
     * Verify CSRF token
     */
    protected function verifyCSRF() {
        // Skip CSRF check for file uploads (handled differently)
        if (!empty($_FILES)) {
            return true;
        }
        
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_POST['csrf_token']) && 
               isset($_SESSION['csrf_token']) && 
               hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    }
    
    /**
     * Output JSON response
     */
    protected function outputResponse() {
        header('Content-Type: application/json');
        echo json_encode($this->response);
        exit;
    }
    
    /**
     * Sanitize input
     * 
     * @param string $input The input to sanitize
     * @return string The sanitized input
     */
    protected function sanitizeInput($input) {
        return mysqli_real_escape_string($this->conn, trim($input));
    }
    
    /**
     * Execute a prepared statement safely
     * 
     * @param string $sql The SQL query with placeholders
     * @param string $types The types of parameters (s: string, i: integer, d: double, b: blob)
     * @param array $params The parameters to bind
     * @return mysqli_stmt|bool The statement object or false on failure
     */
    protected function executeQuery($sql, $types, $params) {
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            Security::logSecurityEvent("Database prepare error", ["error" => $this->conn->error]);
            return false;
        }
        
        if (!empty($types) && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        
        $result = $stmt->execute();
        
        if (!$result) {
            Security::logSecurityEvent("Database execute error", ["error" => $stmt->error]);
        }
        
        return $stmt;
    }
    
    /**
     * Handle file upload safely
     * 
     * @param array $file The $_FILES array element
     * @param string $directory The target directory
     * @param array $allowed_types Array of allowed MIME types
     * @param int $max_size Maximum file size in bytes
     * @return array Status and filename
     */
    protected function handleFileUpload($file, $directory, $allowed_types = [], $max_size = 5242880) {
        $result = [
            "success" => false,
            "filename" => "",
            "error" => ""
        ];
        
        // Check if directory exists, create if not
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        // Validate file exists and no upload errors
        if (!isset($file) || $file["error"] !== 0) {
            $result["error"] = "Erro no upload do arquivo";
            return $result;
        }
        
        // Validate file size
        if ($file["size"] > $max_size) {
            $result["error"] = "O arquivo é muito grande (máximo: " . $max_size / 1048576 . "MB)";
            return $result;
        }
        
        // Validate file type if specified
        if (!empty($allowed_types)) {
            $file_type = mime_content_type($file["tmp_name"]);
            if (!in_array($file_type, $allowed_types)) {
                $result["error"] = "Tipo de arquivo não permitido";
                return $result;
            }
        }
        
        // Generate safe filename
        $extension = pathinfo($file["name"], PATHINFO_EXTENSION);
        $new_filename = bin2hex(random_bytes(8)) . '_' . time() . '.' . $extension;
        $target_path = $directory . $new_filename;
        
        // Move file to target location
        if (move_uploaded_file($file["tmp_name"], $target_path)) {
            $result["success"] = true;
            $result["filename"] = $new_filename;
        } else {
            $result["error"] = "Falha ao mover o arquivo carregado";
        }
        
        return $result;
    }
}
?>
