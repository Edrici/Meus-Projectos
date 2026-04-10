<?php
// ============================================================
//  controllers/VendedorController.php
//  CRUD completo de vendedores + busca QR/nome/bancada
// ============================================================

class VendedorController
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        exigirLogin();
    }

    // ── GET /vendedores ──────────────────────────────────────
    public function listar(): void
    {
        $estado  = limpar($_GET['estado']  ?? '');
        $busca   = limpar($_GET['busca']   ?? '');
        $pagina  = max(1, (int)($_GET['pagina'] ?? 1));
        $porPag  = 20;

        // Construir filtro dinâmico
        $where  = ['v.estado != "inativo"'];
        $params = [];

        if ($estado && in_array($estado, ['regular','atrasado','critico'])) {
            $where[]  = 'v.estado = ?';
            $params[] = $estado;
        }

        if ($busca) {
            $where[]  = '(v.nome LIKE ? OR v.bancada LIKE ? OR v.codigo_qr LIKE ?)';
            $like     = "%$busca%";
            $params   = array_merge($params, [$like, $like, $like]);
        }

        $sql_where = implode(' AND ', $where);

        // Contar total
        $total = (int) $this->db->fetchOne(
            "SELECT COUNT(*) AS total FROM vendedores v WHERE $sql_where",
            $params
        )['total'];

        $pg      = paginacao($total, $porPag, $pagina);
        $params2 = array_merge($params, [$pg['offset'], $porPag]);

        // Buscar dados
        $vendedores = $this->db->fetchAll(
            "SELECT v.*, c.nome AS categoria_nome
               FROM vendedores v
          LEFT JOIN categorias c ON c.id = v.categoria_id
              WHERE $sql_where
           ORDER BY v.nome ASC
              LIMIT ?, ?",
            $params2
        );

        renderLayout('vendedores.lista', [
            'titulo'     => 'Vendedores',
            'vendedores' => $vendedores,
            'paginacao'  => $pg,
            'filtro_estado' => $estado,
            'filtro_busca'  => $busca,
        ]);
    }

    // ── GET /vendedores/novo ─────────────────────────────────
    public function novoForm(): void
    {
        $categorias = $this->db->fetchAll(
            "SELECT id, nome FROM categorias WHERE ativo = 1 ORDER BY nome"
        );

        renderLayout('vendedores.form', [
            'titulo'     => 'Novo Vendedor',
            'categorias' => $categorias,
            'vendedor'   => [],
            'modo'       => 'criar',
        ]);
    }

    // ── POST /vendedores/novo ────────────────────────────────
    public function novoPost(): void
    {
        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token de segurança inválido.', [], 403);
        }

        $campos = limparArray($_POST, ['nome','bi_cnh','telefone','telefone2','bancada','observacoes']);
        $campos['categoria_id'] = (int)($_POST['categoria_id'] ?? 0) ?: null;
        $campos['taxa_mensal']  = (float)($_POST['taxa_mensal'] ?? TAXA_PADRAO);

        // Validações
        $erros = $this->validarCampos($campos);
        if ($erros) {
            jsonResposta(false, implode(' | ', $erros));
        }

        // Verificar bancada duplicada
        $existe = $this->db->fetchOne(
            "SELECT id FROM vendedores WHERE bancada = ? AND estado != 'inativo'",
            [$campos['bancada']]
        );
        if ($existe) {
            jsonResposta(false, 'Esta bancada já está atribuída a outro vendedor activo.');
        }

        // Processar foto
        $fotoPath = null;
        if (!empty($_FILES['foto']['name'])) {
            $fotoPath = processarFoto($_FILES['foto'], 'vendedores');
            if (!$fotoPath) {
                jsonResposta(false, 'Foto inválida. Use JPG, PNG ou WebP até 5MB.');
            }
        }

        // Gerar código QR único
        $codigoQR = gerarCodigoQR();

        // Inserir
        $this->db->beginTransaction();
        try {
            $this->db->query(
                "INSERT INTO vendedores
                   (codigo_qr, nome, bi_cnh, telefone, telefone2, bancada,
                    categoria_id, foto_path, taxa_mensal, cadastrado_por, observacoes)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                [
                    $codigoQR,
                    $campos['nome'],
                    $campos['bi_cnh']   ?: null,
                    $campos['telefone'],
                    $campos['telefone2'] ?: null,
                    $campos['bancada'],
                    $campos['categoria_id'],
                    $fotoPath,
                    $campos['taxa_mensal'],
                    $_SESSION['usuario_id'],
                    $campos['observacoes'] ?: null,
                ]
            );

            $id = (int) $this->db->lastInsertId();
            $this->db->commit();

            registarLog('vendedor_criado', 'vendedores', $id, ['codigo_qr' => $codigoQR]);
            jsonResposta(true, 'Vendedor cadastrado com sucesso!', [
                'id'        => $id,
                'codigo_qr' => $codigoQR,
            ]);
        } catch (Exception $e) {
            $this->db->rollback();
            jsonResposta(false, 'Erro ao cadastrar. Tente novamente.', [], 500);
        }
    }

    // ── GET /vendedores/{id} ─────────────────────────────────
    public function perfil(int $id): void
    {
        $vendedor = $this->buscarPorId($id);
        if (!$vendedor) {
            flashSet('erro', 'Vendedor não encontrado.');
            header('Location: ' . BASE_URL . '/vendedores');
            exit;
        }

        // Histórico de pagamentos (últimos 24)
        $pagamentos = $this->db->fetchAll(
            "SELECT p.*, u.nome AS operador_nome
               FROM pagamentos p
               JOIN usuarios   u ON u.id = p.operador_id
              WHERE p.vendedor_id = ? AND p.anulado = 0
           ORDER BY p.criado_em DESC
              LIMIT 24",
            [$id]
        );

        // Dívidas activas
        $dividas = $this->db->fetchAll(
            "SELECT * FROM dividas
              WHERE vendedor_id = ? AND estado != 'quitada'
           ORDER BY periodo_ref ASC",
            [$id]
        );

        renderLayout('vendedores.perfil', [
            'titulo'    => $vendedor['nome'],
            'vendedor'  => $vendedor,
            'pagamentos'=> $pagamentos,
            'dividas'   => $dividas,
        ]);
    }

    // ── POST /vendedores/{id}/editar ─────────────────────────
    public function editar(int $id): void
    {
        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token inválido.', [], 403);
        }

        $vendedor = $this->buscarPorId($id);
        if (!$vendedor) {
            jsonResposta(false, 'Vendedor não encontrado.', [], 404);
        }

        $campos = limparArray($_POST, ['nome','bi_cnh','telefone','telefone2','bancada','observacoes']);
        $campos['categoria_id'] = (int)($_POST['categoria_id'] ?? 0) ?: null;
        $campos['taxa_mensal']  = (float)($_POST['taxa_mensal'] ?? $vendedor['taxa_mensal']);

        $erros = $this->validarCampos($campos);
        if ($erros) {
            jsonResposta(false, implode(' | ', $erros));
        }

        // Bancada duplicada (excluindo o próprio)
        $existe = $this->db->fetchOne(
            "SELECT id FROM vendedores WHERE bancada = ? AND id != ? AND estado != 'inativo'",
            [$campos['bancada'], $id]
        );
        if ($existe) {
            jsonResposta(false, 'Esta bancada já está atribuída a outro vendedor activo.');
        }

        // Nova foto?
        $fotoPath = $vendedor['foto_path'];
        if (!empty($_FILES['foto']['name'])) {
            $nova = processarFoto($_FILES['foto'], 'vendedores');
            if ($nova) {
                // Remover foto antiga
                if ($fotoPath && file_exists(UPLOADS_PATH . '/' . $fotoPath)) {
                    unlink(UPLOADS_PATH . '/' . $fotoPath);
                }
                $fotoPath = $nova;
            }
        }

        $this->db->query(
            "UPDATE vendedores
                SET nome = ?, bi_cnh = ?, telefone = ?, telefone2 = ?,
                    bancada = ?, categoria_id = ?, foto_path = ?,
                    taxa_mensal = ?, observacoes = ?
              WHERE id = ?",
            [
                $campos['nome'],
                $campos['bi_cnh']     ?: null,
                $campos['telefone'],
                $campos['telefone2']  ?: null,
                $campos['bancada'],
                $campos['categoria_id'],
                $fotoPath,
                $campos['taxa_mensal'],
                $campos['observacoes'] ?: null,
                $id,
            ]
        );

        registarLog('vendedor_editado', 'vendedores', $id);
        jsonResposta(true, 'Dados actualizados com sucesso!', ['id' => $id]);
    }

    // ── POST /vendedores/{id}/inativar ───────────────────────
    public function inativar(int $id): void
    {
        exigirAdmin();

        $this->db->query(
            "UPDATE vendedores SET estado = 'inativo' WHERE id = ?", [$id]
        );

        registarLog('vendedor_inativado', 'vendedores', $id);
        jsonResposta(true, 'Vendedor inactivado com sucesso.');
    }

    // ── GET /api/vendedor/buscar?q= ──────────────────────────
    // Usado pela Caixa (autocomplete + leitura QR)
    public function buscarAPI(): void
    {
        header('Content-Type: application/json');

        $q = limpar($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            echo json_encode([]);
            exit;
        }

        $like = "%$q%";
        $rows = $this->db->fetchAll(
            "SELECT v.id, v.codigo_qr, v.nome, v.bancada, v.foto_path,
                    v.estado, v.divida_total, v.taxa_mensal, v.telefone,
                    c.nome AS categoria
               FROM vendedores v
          LEFT JOIN categorias c ON c.id = v.categoria_id
              WHERE v.estado != 'inativo'
                AND (v.nome LIKE ? OR v.bancada LIKE ? OR v.codigo_qr = ?)
           ORDER BY v.nome ASC
              LIMIT 8",
            [$like, $like, $q]
        );

        // Adicionar URL da foto
        foreach ($rows as &$r) {
            $r['foto_url'] = $r['foto_path']
                ? UPLOADS_URL . '/' . $r['foto_path']
                : null;
        }

        echo json_encode($rows, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── GET /api/vendedor/{id} ───────────────────────────────
    public function buscarPorIdAPI(int $id): void
    {
        header('Content-Type: application/json');

        $v = $this->buscarPorId($id);
        if (!$v) {
            http_response_code(404);
            echo json_encode(['erro' => 'Não encontrado']);
            exit;
        }
        $v['foto_url'] = $v['foto_path']
            ? UPLOADS_URL . '/' . $v['foto_path']
            : null;

        echo json_encode($v, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── PRIVADO: buscar por ID ───────────────────────────────
    private function buscarPorId(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT v.*, c.nome AS categoria_nome
               FROM vendedores v
          LEFT JOIN categorias c ON c.id = v.categoria_id
              WHERE v.id = ? LIMIT 1",
            [$id]
        );
    }

    // ── PRIVADO: validar campos obrigatórios ─────────────────
    private function validarCampos(array $c): array
    {
        $erros = [];
        if (empty($c['nome']))     $erros[] = 'Nome é obrigatório.';
        if (empty($c['telefone'])) $erros[] = 'Telefone é obrigatório.';
        if (empty($c['bancada']))  $erros[] = 'Bancada é obrigatória.';

        if (!empty($c['taxa_mensal']) && $c['taxa_mensal'] < 0) {
            $erros[] = 'Taxa mensal inválida.';
        }
        return $erros;
    }
}
