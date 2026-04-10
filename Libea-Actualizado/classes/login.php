<?php


class login
{
    public $usuario;
    public $senha;

    public function __construct($usuario,$senha)
    {
        $this->usuario = $usuario;
        $this->senha = $senha;
    }

    public function verifica(){
        // Sanitize inputs to prevent SQL injection
        $conn = buscaConexao();
        $usuario = mysqli_real_escape_string($conn, $this->usuario);
        
        // Use prepared statements for better security
        $stmt = $conn->prepare("SELECT id, senha FROM usuario WHERE (usuario = ? OR email = ?)");
        $stmt->bind_param("ss", $usuario, $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            $data["estado"] = "erro";
            $data["texto"] = "Nome de utilizador, email ou palavra-passe errada.";
        } else {
            $user = $result->fetch_assoc();
            
            // Verify password using password_verify (for new passwords)
            // With backward compatibility for MD5 (legacy passwords)
            if (password_verify($this->senha, $user['senha']) || md5($this->senha) === $user['senha']) {
                
                // If still using MD5, upgrade to bcrypt
                if (md5($this->senha) === $user['senha']) {
                    // Update the password hash in the database
                    $newHash = password_hash($this->senha, PASSWORD_BCRYPT);
                    $updateStmt = $conn->prepare("UPDATE usuario SET senha = ? WHERE id = ?");
                    $updateStmt->bind_param("si", $newHash, $user['id']);
                    $updateStmt->execute();
                    $updateStmt->close();
                }
                
                // Generate a secure token
                $bid = bin2hex(random_bytes(32));
                
                // Set secure cookies
                $secure = isset($_SERVER['HTTPS']); // Set to true on HTTPS
                $httponly = true; // Prevent JavaScript access
                
                setcookie("uid", $user['id'], [
                    'expires' => time() + 60*60*24*30,
                    'path' => '/',
                    'secure' => $secure,
                    'httponly' => $httponly,
                    'samesite' => 'Lax'
                ]);
                
                setcookie("bid", $bid, [
                    'expires' => time() + 60*60*24*30,
                    'path' => '/',
                    'secure' => $secure,
                    'httponly' => $httponly,
                    'samesite' => 'Lax'
                ]);
                
                $tempo = time();
                
                // Store session in database using prepared statement
                $insertStmt = $conn->prepare("INSERT INTO seguranca (uid, bid, tempo) VALUES (?, ?, ?)");
                $insertStmt->bind_param("isi", $user['id'], $bid, $tempo);
                $insertStmt->execute();
                $insertStmt->close();
                
                $data["estado"] = "ok";
                $data["texto"] = null;
            } else {
                $data["estado"] = "erro";
                $data["texto"] = "Nome de utilizador, email ou palavra-passe errada.";
            }
        }
        
        $stmt->close();
        return $data;
    }
}