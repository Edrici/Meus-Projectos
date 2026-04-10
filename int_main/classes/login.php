<?php

class Login
{
    private string $usuario;
    private string $senha;
    private bool $remember;

    public function __construct($usuario, $senha, $remember = false)
    {
        $this->usuario  = trim($usuario);
        $this->senha    = $senha;
        $this->remember = (bool) $remember;
    }

    public function verifica(): array
    {
        $conn = buscaConexao();

        // Buscar utilizador
        $stmt = $conn->prepare(
            "SELECT id, senha FROM usuario WHERE usuario = ? LIMIT 1"
        );
        $stmt->bind_param("s", $this->usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return $this->erroLogin();
        }

        $user = $result->fetch_assoc();

        // Verificação da senha (bcrypt ou legado MD5)
        if (
            !password_verify($this->senha, $user['senha']) &&
            md5($this->senha) !== $user['senha']
        ) {
            return $this->erroLogin();
        }

        // Iniciar sessão
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['admin_id'] = (int) $user['id'];

        // Log de login
        $agora = date('Y-m-d H:i:s');
        $stmtLog = $conn->prepare(
            "INSERT INTO logs_login (admin_id, ultimo_login) VALUES (?, ?)"
        );
        $stmtLog->bind_param("is", $user['id'], $agora);
        $stmtLog->execute();
        $stmtLog->close();

        // Upgrade automático MD5 → bcrypt
        if (md5($this->senha) === $user['senha']) {
            $newHash = password_hash($this->senha, PASSWORD_BCRYPT);
            $update = $conn->prepare(
                "UPDATE usuario SET senha = ? WHERE id = ?"
            );
            $update->bind_param("si", $newHash, $user['id']);
            $update->execute();
            $update->close();
        }

        // Limpar cookies antigos
        setcookie("uid", "", time() - 3600, "/");
        setcookie("bid", "", time() - 3600, "/");

        // Token de sessão
        $bid = bin2hex(random_bytes(32));
        $secure = !empty($_SERVER['HTTPS']);

        // Definir tipo de cookie conforme "Lembrar-me"
        if ($this->remember) {
            // Persistente (30 dias)
            $cookieOptions = [
                'expires'  => time() + (60 * 60 * 24 * 30),
                'path'     => '/',
                'secure'   => $secure,
                'httponly' => true,
                'samesite' => 'Lax'
            ];
        } else {
            // Sessão (fecha navegador)
            $cookieOptions = [
                'path'     => '/',
                'secure'   => $secure,
                'httponly' => true,
                'samesite' => 'Lax'
            ];
        }

        // Criar cookies
        setcookie("uid", $user['id'], $cookieOptions);
        setcookie("bid", $bid, $cookieOptions);

        // Guardar sessão no banco
        $tempo = time();
        $insert = $conn->prepare(
            "INSERT INTO seguranca (uid, bid, tempo) VALUES (?, ?, ?)"
        );
        $insert->bind_param("isi", $user['id'], $bid, $tempo);
        $insert->execute();
        $insert->close();

        return [
            "estado" => "ok",
            "texto"  => null
        ];
    }

    private function erroLogin(): array
    {
        return [
            "estado" => "erro",
            "texto"  => "Nome de utilizador ou palavra-passe errada."
        ];
    }
}
