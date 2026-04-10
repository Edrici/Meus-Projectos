<?php
// ============================================================
//  controllers/UsuarioController.php
//  Gestão de utilizadores (admin e operadores)
// ============================================================

class UsuarioController
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        exigirAdmin(); // só admins acedem a esta área
    }

    // ── GET /usuarios ────────────────────────────────────────
    public function listar(): void
    {
        $usuarios = $this->db->fetchAll(
            "SELECT id, nome, email, perfil, ativo, ultimo_acesso, criado_em
               FROM usuarios
           ORDER BY perfil ASC, nome ASC"
        );

        $kpis = $this->db->fetchOne(
            "SELECT
               SUM(perfil = 'admin')    AS admins,
               SUM(perfil = 'operador') AS operadores,
               SUM(ativo = 1)           AS ativos
             FROM usuarios"
        );

        renderLayout('usuarios.lista', [
            'titulo'   => 'Usuários',
            'usuarios' => $usuarios,
            'kpis'     => $kpis,
        ]);
    }

    // ── POST /usuarios/novo ──────────────────────────────────
    public function novo(): void
    {
        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token inválido.', [], 403);
        }

        $nome   = limpar($_POST['nome']   ?? '');
        $email  = limpar($_POST['email']  ?? '');
        $perfil = limpar($_POST['perfil'] ?? 'operador');
        $senha  = $_POST['senha']         ?? '';
        $conf   = $_POST['confirmar']     ?? '';

        // Validações
        $erros = [];
        if (empty($nome))                         $erros[] = 'Nome obrigatório.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'Email inválido.';
        if (!in_array($perfil, ['admin','operador']))    $erros[] = 'Perfil inválido.';
        if (strlen($senha) < 8)                   $erros[] = 'Senha mínimo 8 caracteres.';
        if ($senha !== $conf)                      $erros[] = 'As senhas não coincidem.';

        if ($erros) jsonResposta(false, implode(' | ', $erros));

        // Email duplicado
        $existe = $this->db->fetchOne(
            "SELECT id FROM usuarios WHERE email = ?", [$email]
        );
        if ($existe) jsonResposta(false, 'Email já cadastrado.');

        $hash = password_hash($senha, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);

        $this->db->query(
            "INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (?,?,?,?)",
            [$nome, $email, $hash, $perfil]
        );

        $id = (int) $this->db->lastInsertId();
        registarLog('usuario_criado', 'usuarios', $id, ['email' => $email, 'perfil' => $perfil]);
        jsonResposta(true, 'Usuário criado com sucesso!', ['id' => $id]);
    }

    // ── POST /usuarios/{id}/editar ───────────────────────────
    public function editar(int $id): void
    {
        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token inválido.', [], 403);
        }

        $usuario = $this->db->fetchOne(
            "SELECT id FROM usuarios WHERE id = ?", [$id]
        );
        if (!$usuario) jsonResposta(false, 'Usuário não encontrado.', [], 404);

        $nome   = limpar($_POST['nome']   ?? '');
        $email  = limpar($_POST['email']  ?? '');
        $perfil = limpar($_POST['perfil'] ?? 'operador');

        if (empty($nome))  jsonResposta(false, 'Nome obrigatório.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jsonResposta(false, 'Email inválido.');

        // Email duplicado (excluindo o próprio)
        $existe = $this->db->fetchOne(
            "SELECT id FROM usuarios WHERE email = ? AND id != ?", [$email, $id]
        );
        if ($existe) jsonResposta(false, 'Email já em uso por outro usuário.');

        $this->db->query(
            "UPDATE usuarios SET nome = ?, email = ?, perfil = ? WHERE id = ?",
            [$nome, $email, $perfil, $id]
        );

        // Resetar senha (opcional)
        $novaSenha = $_POST['nova_senha'] ?? '';
        if (!empty($novaSenha)) {
            if (strlen($novaSenha) < 8) {
                jsonResposta(false, 'Nova senha mínimo 8 caracteres.');
            }
            $hash = password_hash($novaSenha, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
            $this->db->query(
                "UPDATE usuarios SET senha_hash = ? WHERE id = ?", [$hash, $id]
            );
        }

        registarLog('usuario_editado', 'usuarios', $id);
        jsonResposta(true, 'Usuário actualizado com sucesso!');
    }

    // ── POST /usuarios/{id}/toggle-ativo ────────────────────
    public function toggleAtivo(int $id): void
    {
        // Impedir auto-desactivação
        if ($id === (int)$_SESSION['usuario_id']) {
            jsonResposta(false, 'Não pode desactivar a sua própria conta.');
        }

        $this->db->query(
            "UPDATE usuarios SET ativo = NOT ativo WHERE id = ?", [$id]
        );

        $row = $this->db->fetchOne("SELECT ativo FROM usuarios WHERE id = ?", [$id]);
        $estado = $row['ativo'] ? 'activado' : 'desactivado';

        registarLog('usuario_' . $estado, 'usuarios', $id);
        jsonResposta(true, "Usuário $estado com sucesso.");
    }

    // ── POST /usuarios/{id}/eliminar ─────────────────────────
    public function eliminar(int $id): void
    {
        if ($id === (int)$_SESSION['usuario_id']) {
            jsonResposta(false, 'Não pode eliminar a sua própria conta.');
        }

        // Verificar se tem pagamentos associados
        $temPag = $this->db->fetchOne(
            "SELECT COUNT(*) AS qtd FROM pagamentos WHERE operador_id = ?", [$id]
        );
        if ((int)$temPag['qtd'] > 0) {
            // Soft delete: apenas desactivar
            $this->db->query(
                "UPDATE usuarios SET ativo = 0 WHERE id = ?", [$id]
            );
            registarLog('usuario_desativado', 'usuarios', $id);
            jsonResposta(true, 'Usuário desactivado (tem registos associados, não pode ser eliminado).');
        }

        $this->db->query("DELETE FROM usuarios WHERE id = ?", [$id]);
        registarLog('usuario_eliminado', 'usuarios', $id);
        jsonResposta(true, 'Usuário eliminado com sucesso.');
    }
}
