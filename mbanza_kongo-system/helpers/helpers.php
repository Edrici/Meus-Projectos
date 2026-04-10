<?php
// ============================================================
//  helpers/helpers.php
//  Funções auxiliares globais do sistema
// ============================================================

// ── SESSÃO ───────────────────────────────────────────────────

function iniciarSessao(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => APP_ENV === 'production',
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_start();
    }
}

function usuarioLogado(): bool
{
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

function exigirLogin(): void
{
    if (!usuarioLogado()) {
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}

function exigirAdmin(): void
{
    exigirLogin();
    if ($_SESSION['usuario_perfil'] !== 'admin') {
        jsonResposta(false, 'Acesso negado. Apenas administradores.', [], 403);
    }
}

function sessaoUsuario(): array
{
    return [
        'id'     => $_SESSION['usuario_id']     ?? null,
        'nome'   => $_SESSION['usuario_nome']   ?? '',
        'email'  => $_SESSION['usuario_email']  ?? '',
        'perfil' => $_SESSION['usuario_perfil'] ?? '',
    ];
}

// ── CSRF ─────────────────────────────────────────────────────

function gerarCsrfToken(): string
{
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function validarCsrfToken(string $token): bool
{
    return isset($_SESSION[CSRF_TOKEN_NAME])
        && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function csrfInput(): string
{
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME
         . '" value="' . gerarCsrfToken() . '">';
}

// ── RESPOSTAS JSON ────────────────────────────────────────────

function jsonResposta(bool $sucesso, string $mensagem, array $dados = [], int $httpCode = 200): never
{
    http_response_code($httpCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'sucesso'   => $sucesso,
        'mensagem'  => $mensagem,
        'dados'     => $dados,
        'timestamp' => date('c'),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── FORMATAÇÃO ────────────────────────────────────────────────

function formatarKwanza(float $valor): string
{
    return number_format($valor, 2, ',', '.') . ' Kz';
}

function formatarData(string $data, string $formato = 'd/m/Y'): string
{
    if (empty($data) || $data === '0000-00-00') return '—';
    return date($formato, strtotime($data));
}

function formatarDataHora(string $data): string
{
    return formatarData($data, 'd/m/Y H:i');
}

function truncar(string $texto, int $max = 60): string
{
    return mb_strlen($texto) > $max
        ? mb_substr($texto, 0, $max) . '…'
        : $texto;
}

// ── QR CODE ──────────────────────────────────────────────────

function gerarCodigoQR(): string
{
    $db   = Database::getInstance();
    $ano  = date('Y');

    // Busca o maior número sequencial do ano
    $row = $db->fetchOne(
        "SELECT codigo_qr FROM vendedores
          WHERE codigo_qr LIKE :prefixo
          ORDER BY id DESC LIMIT 1",
        ['prefixo' => PREFIXO_QR . '-' . $ano . '-%']
    );

    $seq = 1;
    if ($row) {
        $partes = explode('-', $row['codigo_qr']);
        $seq    = (int) end($partes) + 1;
    }

    return sprintf('%s-%s-%04d', PREFIXO_QR, $ano, $seq);
}

// ── UPLOAD DE FOTO ────────────────────────────────────────────

function processarFoto(array $arquivo, string $pasta = 'vendedores'): string|false
{
    if ($arquivo['error'] !== UPLOAD_ERR_OK) return false;
    if ($arquivo['size']  > MAX_UPLOAD_SIZE) return false;

    $tipo = mime_content_type($arquivo['tmp_name']);
    if (!in_array($tipo, ALLOWED_IMG_TYPES, true)) return false;

    $ext  = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $nome = uniqid($pasta . '_', true) . '.' . strtolower($ext);
    $dest = UPLOADS_PATH . '/' . $pasta . '/' . $nome;

    if (!is_dir(UPLOADS_PATH . '/' . $pasta)) {
        mkdir(UPLOADS_PATH . '/' . $pasta, 0755, true);
    }

    return move_uploaded_file($arquivo['tmp_name'], $dest)
        ? $pasta . '/' . $nome
        : false;
}

// ── AUDITORIA ────────────────────────────────────────────────

function registarLog(string $accao, string $tabela = '', int $idRef = 0, array $detalhes = []): void
{
    try {
        $db  = Database::getInstance();
        $uid = $_SESSION['usuario_id'] ?? null;
        $db->query(
            "INSERT INTO logs_acesso (usuario_id, accao, tabela_ref, id_ref, ip, detalhes)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $uid,
                $accao,
                $tabela ?: null,
                $idRef  ?: null,
                $_SERVER['REMOTE_ADDR'] ?? null,
                $detalhes ? json_encode($detalhes) : null,
            ]
        );
    } catch (Exception) {
        // log silencioso — não interrompe o fluxo
    }
}

// ── SANITIZAÇÃO ──────────────────────────────────────────────

function limpar(string $val): string
{
    return trim(htmlspecialchars(strip_tags($val), ENT_QUOTES, 'UTF-8'));
}

function limparArray(array $dados, array $campos): array
{
    $result = [];
    foreach ($campos as $campo) {
        $result[$campo] = isset($dados[$campo]) ? limpar($dados[$campo]) : '';
    }
    return $result;
}

// ── VIEW RENDERER ────────────────────────────────────────────

function renderView(string $view, array $dados = []): void
{
    extract($dados);
    $viewPath = VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
    if (!file_exists($viewPath)) {
        die("View não encontrada: $view");
    }
    require $viewPath;
}

function renderLayout(string $view, array $dados = [], string $layout = 'main'): void
{
    $dados['view_content'] = $view;
    $dados['view_data']    = $dados;
    renderView('layouts/' . $layout, $dados);
}

// ── FLASH MESSAGES ────────────────────────────────────────────

function flashSet(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function flashGet(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// ── PAGINAÇÃO ────────────────────────────────────────────────

function paginacao(int $total, int $porPagina, int $paginaAtual): array
{
    $totalPaginas = (int) ceil($total / $porPagina);
    $offset       = ($paginaAtual - 1) * $porPagina;
    return [
        'total'        => $total,
        'por_pagina'   => $porPagina,
        'pagina_atual' => $paginaAtual,
        'total_paginas'=> $totalPaginas,
        'offset'       => max(0, $offset),
        'tem_anterior' => $paginaAtual > 1,
        'tem_proxima'  => $paginaAtual < $totalPaginas,
    ];
}
