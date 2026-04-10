<?php
// ============================================================
//  controllers/AuthController.php
//  Autenticação: login, logout, reset de senha
// ============================================================

class AuthController
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ── GET /login ──────────────────────────────────────────
    public function loginForm(): void
    {
        if (usuarioLogado()) {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
        renderView('auth.login', ['titulo' => 'Acesso ao Sistema']);
    }

    // ── POST /login ─────────────────────────────────────────
    public function loginPost(): void
    {
        // Validar CSRF
        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            flashSet('erro', 'Token de segurança inválido. Tente novamente.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $email = limpar($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        // Validações básicas
        if (empty($email) || empty($senha)) {
            flashSet('erro', 'Preencha o email e a senha.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Buscar utilizador
        $usuario = $this->db->fetchOne(
            "SELECT id, nome, email, senha_hash, perfil, ativo
               FROM usuarios
              WHERE email = ? AND ativo = 1
              LIMIT 1",
            [$email]
        );

        if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
            // Delay anti-brute-force
            sleep(1);
            registarLog('login_falhou', 'usuarios', 0, ['email' => $email]);
            flashSet('erro', 'Email ou senha incorretos.');
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Iniciar sessão
        session_regenerate_id(true);
        $_SESSION['usuario_id']     = $usuario['id'];
        $_SESSION['usuario_nome']   = $usuario['nome'];
        $_SESSION['usuario_email']  = $usuario['email'];
        $_SESSION['usuario_perfil'] = $usuario['perfil'];

        // Atualizar último acesso
        $this->db->query(
            "UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = ?",
            [$usuario['id']]
        );

        registarLog('login_sucesso', 'usuarios', $usuario['id']);

        header('Location: ' . BASE_URL . '/dashboard');
        exit;
    }

    // ── GET /logout ─────────────────────────────────────────
    public function logout(): void
    {
        $uid = $_SESSION['usuario_id'] ?? 0;
        registarLog('logout', 'usuarios', $uid);

        session_unset();
        session_destroy();

        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    // ── GET /recuperar-senha ────────────────────────────────
    public function recuperarForm(): void
    {
        renderView('auth.recuperar', ['titulo' => 'Recuperar Senha']);
    }

    // ── POST /recuperar-senha ───────────────────────────────
    public function recuperarPost(): void
    {
        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token inválido.', [], 403);
        }

        $email = limpar($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResposta(false, 'Email inválido.');
        }

        $usuario = $this->db->fetchOne(
            "SELECT id FROM usuarios WHERE email = ? AND ativo = 1",
            [$email]
        );

        // Resposta genérica (não revelar se email existe)
        if ($usuario) {
            $token   = bin2hex(random_bytes(32));
            $expira  = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $this->db->query(
                "UPDATE usuarios SET token_reset = ?, token_expira = ? WHERE id = ?",
                [$token, $expira, $usuario['id']]
            );
            // TODO: enviar email com link de reset
            // mailer::enviar($email, 'Recuperação de Senha', 'reset', ['token' => $token]);
        }

        jsonResposta(true, 'Se o email existir, receberá instruções de recuperação.');
    }

    // ── POST /alterar-senha ─────────────────────────────────
    public function alterarSenha(): void
    {
        exigirLogin();

        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token inválido.', [], 403);
        }

        $senhaAtual = $_POST['senha_atual']    ?? '';
        $novaSenha  = $_POST['nova_senha']     ?? '';
        $confirmar  = $_POST['confirmar_senha']?? '';

        if ($novaSenha !== $confirmar) {
            jsonResposta(false, 'As senhas não coincidem.');
        }

        if (strlen($novaSenha) < 8) {
            jsonResposta(false, 'A senha deve ter pelo menos 8 caracteres.');
        }

        $uid = $_SESSION['usuario_id'];
        $row = $this->db->fetchOne(
            "SELECT senha_hash FROM usuarios WHERE id = ?", [$uid]
        );

        if (!$row || !password_verify($senhaAtual, $row['senha_hash'])) {
            jsonResposta(false, 'Senha actual incorreta.', [], 401);
        }

        $hash = password_hash($novaSenha, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
        $this->db->query(
            "UPDATE usuarios SET senha_hash = ? WHERE id = ?",
            [$hash, $uid]
        );

        registarLog('senha_alterada', 'usuarios', $uid);
        jsonResposta(true, 'Senha alterada com sucesso!');
    }
}
