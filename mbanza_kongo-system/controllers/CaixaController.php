<?php
// ============================================================
//  controllers/CaixaController.php
//  Registo de cobranças, geração de factura, listagem do dia
// ============================================================

class CaixaController
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        exigirLogin();
    }

    // ── GET /caixa ───────────────────────────────────────────
    public function index(): void
    {
        // Resumo do dia
        $resumoDia = $this->db->fetchOne(
            "SELECT
                COUNT(*)          AS total_cobr,
                COALESCE(SUM(valor), 0) AS total_val
               FROM pagamentos
              WHERE DATE(criado_em) = CURDATE() AND anulado = 0"
        );

        // Últimos 10 pagamentos do operador na sessão
        $recentes = $this->db->fetchAll(
            "SELECT p.*, v.nome AS vend_nome, v.bancada, v.foto_path
               FROM pagamentos p
               JOIN vendedores v ON v.id = p.vendedor_id
              WHERE DATE(p.criado_em) = CURDATE()
                AND p.operador_id = ?
                AND p.anulado = 0
           ORDER BY p.criado_em DESC
              LIMIT 10",
            [$_SESSION['usuario_id']]
        );

        renderLayout('caixa.index', [
            'titulo'    => 'Caixa',
            'resumo'    => $resumoDia,
            'recentes'  => $recentes,
        ]);
    }

    // ── POST /caixa/registar ─────────────────────────────────
    public function registar(): void
    {
        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token de segurança inválido.', [], 403);
        }

        $vendedorId    = (int)($_POST['vendedor_id']   ?? 0);
        $valor         = (float)($_POST['valor']       ?? 0);
        $tipo          = limpar($_POST['tipo_pagamento'] ?? 'dinheiro');
        $periodoRefRaw = limpar($_POST['periodo_ref']  ?? date('Y-m-01'));

        // Validações
        if ($vendedorId <= 0) {
            jsonResposta(false, 'Vendedor não identificado.');
        }
        if ($valor <= 0) {
            jsonResposta(false, 'O valor deve ser maior que zero.');
        }
        if (!in_array($tipo, ['dinheiro','multicaixa','transferencia','outro'])) {
            jsonResposta(false, 'Tipo de pagamento inválido.');
        }

        // Buscar vendedor
        $vendedor = $this->db->fetchOne(
            "SELECT id, nome, bancada, estado, divida_total FROM vendedores
              WHERE id = ? AND estado != 'inativo' LIMIT 1",
            [$vendedorId]
        );

        if (!$vendedor) {
            jsonResposta(false, 'Vendedor não encontrado ou inactivo.', [], 404);
        }

        // Gerar referência única
        $ref = $this->gerarReferencia();

        $this->db->beginTransaction();
        try {
            // Inserir pagamento
            $this->db->query(
                "INSERT INTO pagamentos
                   (referencia, vendedor_id, operador_id, valor, tipo_pagamento, periodo_ref, observacoes)
                 VALUES (?, ?, ?, ?, ?, ?, ?)",
                [
                    $ref,
                    $vendedorId,
                    $_SESSION['usuario_id'],
                    $valor,
                    $tipo,
                    $periodoRefRaw,
                    limpar($_POST['observacoes'] ?? ''),
                ]
            );
            $pagId = (int) $this->db->lastInsertId();

            // Atualizar último pagamento e dívida
            $novaDivida = max(0, $vendedor['divida_total'] - $valor);
            $novoEstado = $this->calcularEstado($novaDivida, $vendedor['divida_total']);

            $this->db->query(
                "UPDATE vendedores
                    SET ultimo_pagamento = CURDATE(),
                        divida_total     = ?,
                        estado           = ?
                  WHERE id = ?",
                [$novaDivida, $novoEstado, $vendedorId]
            );

            // Quitar dívidas (FIFO: mais antigas primeiro)
            $this->quitarDividas($vendedorId, $valor);

            $this->db->commit();

            registarLog('pagamento_registado', 'pagamentos', $pagId, [
                'ref'     => $ref,
                'valor'   => $valor,
                'tipo'    => $tipo,
                'vendedor'=> $vendedorId,
            ]);

            jsonResposta(true, 'Pagamento registado!', [
                'pagamento_id' => $pagId,
                'referencia'   => $ref,
                'vendedor'     => $vendedor['nome'],
                'bancada'      => $vendedor['bancada'],
                'valor'        => $valor,
                'tipo'         => $tipo,
                'operador'     => $_SESSION['usuario_nome'],
                'data_hora'    => date('d/m/Y H:i'),
            ]);

        } catch (Exception $e) {
            $this->db->rollback();
            jsonResposta(false, 'Erro ao registar pagamento. Tente novamente.', [], 500);
        }
    }

    // ── POST /caixa/anular/{id} ──────────────────────────────
    public function anular(int $id): void
    {
        exigirAdmin();

        if (!validarCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
            jsonResposta(false, 'Token inválido.', [], 403);
        }

        $pag = $this->db->fetchOne(
            "SELECT * FROM pagamentos WHERE id = ? AND anulado = 0",
            [$id]
        );

        if (!$pag) {
            jsonResposta(false, 'Pagamento não encontrado ou já anulado.', [], 404);
        }

        $this->db->beginTransaction();
        try {
            // Marcar como anulado
            $this->db->query(
                "UPDATE pagamentos
                    SET anulado = 1, anulado_por = ?, anulado_em = NOW()
                  WHERE id = ?",
                [$_SESSION['usuario_id'], $id]
            );

            // Reverter dívida do vendedor
            $this->db->query(
                "UPDATE vendedores
                    SET divida_total = divida_total + ?
                  WHERE id = ?",
                [$pag['valor'], $pag['vendedor_id']]
            );

            $this->db->commit();
            registarLog('pagamento_anulado', 'pagamentos', $id, ['valor' => $pag['valor']]);
            jsonResposta(true, 'Pagamento anulado com sucesso.');

        } catch (Exception $e) {
            $this->db->rollback();
            jsonResposta(false, 'Erro ao anular pagamento.', [], 500);
        }
    }

    // ── GET /api/caixa/resumo-hoje ───────────────────────────
    public function resumoHojeAPI(): void
    {
        header('Content-Type: application/json');

        $dados = $this->db->fetchOne(
            "SELECT
                COUNT(*)                      AS total_cobr,
                COALESCE(SUM(valor), 0)       AS total_val,
                COUNT(DISTINCT vendedor_id)   AS vendedores_pagaram
               FROM pagamentos
              WHERE DATE(criado_em) = CURDATE() AND anulado = 0"
        );

        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── PRIVADO: gerar referência ────────────────────────────
    private function gerarReferencia(): string
    {
        $ultimo = $this->db->fetchOne(
            "SELECT referencia FROM pagamentos ORDER BY id DESC LIMIT 1"
        );

        $seq = 1;
        if ($ultimo) {
            preg_match('/(\d+)$/', $ultimo['referencia'], $m);
            $seq = (int)($m[1] ?? 0) + 1;
        }

        return sprintf('MMK-PAG-%06d', $seq);
    }

    // ── PRIVADO: calcular estado ─────────────────────────────
    private function calcularEstado(float $divida, float $taxa): string
    {
        if ($divida <= 0)                     return 'regular';
        if ($divida < $taxa * DIAS_ATRASADO)  return 'atrasado';
        return 'critico';
    }

    // ── PRIVADO: quitar dívidas FIFO ─────────────────────────
    private function quitarDividas(int $vendedorId, float $valorPago): void
    {
        $dividas = $this->db->fetchAll(
            "SELECT id, valor_pendente FROM dividas
              WHERE vendedor_id = ? AND estado IN ('pendente','parcial')
           ORDER BY periodo_ref ASC",
            [$vendedorId]
        );

        $restante = $valorPago;
        foreach ($dividas as $d) {
            if ($restante <= 0) break;

            if ($restante >= $d['valor_pendente']) {
                $restante -= $d['valor_pendente'];
                $this->db->query(
                    "UPDATE dividas SET valor_pendente = 0, estado = 'quitada' WHERE id = ?",
                    [$d['id']]
                );
            } else {
                $this->db->query(
                    "UPDATE dividas
                        SET valor_pendente = valor_pendente - ?, estado = 'parcial'
                      WHERE id = ?",
                    [$restante, $d['id']]
                );
                $restante = 0;
            }
        }
    }
}
