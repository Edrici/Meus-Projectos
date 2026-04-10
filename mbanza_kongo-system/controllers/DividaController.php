<?php
// ============================================================
//  controllers/DividaController.php
//  Controlo de dívidas, actualização de estados, alertas
// ============================================================

class DividaController
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        exigirLogin();
    }

    // ── GET /dividas ─────────────────────────────────────────
    public function index(): void
    {
        $filtro = limpar($_GET['estado'] ?? '');

        $where  = ["v.divida_total > 0", "v.estado != 'inativo'"];
        $params = [];

        if ($filtro && in_array($filtro, ['atrasado','critico'])) {
            $where[]  = "v.estado = ?";
            $params[] = $filtro;
        }

        $sql_where = implode(' AND ', $where);

        $devedores = $this->db->fetchAll(
            "SELECT v.id, v.nome, v.bancada, v.telefone, v.taxa_mensal,
                    v.divida_total, v.estado, v.ultimo_pagamento,
                    c.nome AS categoria,
                    DATEDIFF(CURDATE(), COALESCE(v.ultimo_pagamento, v.criado_em)) AS dias_atraso
               FROM vendedores v
          LEFT JOIN categorias c ON c.id = v.categoria_id
              WHERE $sql_where
           ORDER BY v.estado DESC, v.divida_total DESC",
            $params
        );

        $kpis = $this->db->fetchOne(
            "SELECT
               SUM(estado = 'atrasado')         AS atrasados,
               SUM(estado = 'critico')           AS criticos,
               COALESCE(SUM(divida_total), 0)    AS total_dividas
             FROM vendedores
            WHERE divida_total > 0 AND estado != 'inativo'"
        );

        renderLayout('dividas.index', [
            'titulo'    => 'Dívidas',
            'devedores' => $devedores,
            'kpis'      => $kpis,
            'filtro'    => $filtro,
        ]);
    }

    // ── POST /dividas/gerar-mensal ───────────────────────────
    // Cron: executar no 1º dia de cada mês para gerar dívidas
    public function gerarMensal(): void
    {
        exigirAdmin();

        $mes = date('Y-m-01');

        // Verificar se já foi gerado neste mês
        $jaGerado = $this->db->fetchOne(
            "SELECT COUNT(*) AS qtd FROM dividas WHERE periodo_ref = ?", [$mes]
        );
        if ((int)$jaGerado['qtd'] > 0) {
            jsonResposta(false, 'Dívidas deste mês já foram geradas.');
        }

        // Buscar vendedores activos
        $vendedores = $this->db->fetchAll(
            "SELECT id, taxa_mensal FROM vendedores WHERE estado != 'inativo'"
        );

        $this->db->beginTransaction();
        try {
            foreach ($vendedores as $v) {
                // Verificar se já pagou este mês
                $pago = $this->db->fetchOne(
                    "SELECT COALESCE(SUM(valor),0) AS total
                       FROM pagamentos
                      WHERE vendedor_id = ?
                        AND DATE_FORMAT(criado_em, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')
                        AND anulado = 0",
                    [$v['id']]
                );

                $valorPago = (float)$pago['total'];
                $pendente  = max(0, $v['taxa_mensal'] - $valorPago);

                if ($pendente > 0) {
                    $this->db->query(
                        "INSERT INTO dividas (vendedor_id, valor_original, valor_pendente, periodo_ref)
                         VALUES (?, ?, ?, ?)",
                        [$v['id'], $v['taxa_mensal'], $pendente, $mes]
                    );

                    // Acumular dívida no vendedor
                    $this->db->query(
                        "UPDATE vendedores
                            SET divida_total = divida_total + ?
                          WHERE id = ?",
                        [$pendente, $v['id']]
                    );
                }
            }
            $this->db->commit();
            registarLog('dividas_geradas_mensal', 'dividas', 0, ['mes' => $mes]);
            jsonResposta(true, 'Dívidas mensais geradas com sucesso!');
        } catch (Exception $e) {
            $this->db->rollback();
            jsonResposta(false, 'Erro ao gerar dívidas.', [], 500);
        }
    }

    // ── POST /cron/atualizar-estados ─────────────────────────
    // Cron diário: recalcula estados (regular/atrasado/crítico)
    public function atualizarEstados(): void
    {
        // Atrasado: tem dívida e último pagamento > DIAS_ATRASADO dias
        $this->db->query(
            "UPDATE vendedores
                SET estado = 'atrasado'
              WHERE divida_total > 0
                AND estado = 'regular'
                AND DATEDIFF(CURDATE(), COALESCE(ultimo_pagamento, criado_em)) >= ?
                AND estado != 'inativo'",
            [DIAS_ATRASADO]
        );

        // Crítico: dívida e último pagamento > DIAS_CRITICO dias
        $this->db->query(
            "UPDATE vendedores
                SET estado = 'critico'
              WHERE divida_total > 0
                AND DATEDIFF(CURDATE(), COALESCE(ultimo_pagamento, criado_em)) >= ?
                AND estado != 'inativo'",
            [DIAS_CRITICO]
        );

        // Voltar a regular: dívida quitada
        $this->db->query(
            "UPDATE vendedores
                SET estado = 'regular'
              WHERE divida_total <= 0
                AND estado IN ('atrasado','critico')"
        );

        // Actualizar dias_atraso na tabela dividas
        $this->db->query(
            "UPDATE dividas d
               JOIN vendedores v ON v.id = d.vendedor_id
                SET d.dias_atraso = DATEDIFF(CURDATE(), d.periodo_ref)
              WHERE d.estado IN ('pendente','parcial')"
        );

        registarLog('estados_atualizados', 'vendedores');
        jsonResposta(true, 'Estados actualizados com sucesso.', [
            'executado_em' => date('c'),
        ]);
    }

    // ── GET /api/dividas/resumo ──────────────────────────────
    public function resumoAPI(): void
    {
        header('Content-Type: application/json');

        $dados = $this->db->fetchOne(
            "SELECT
               SUM(estado = 'atrasado')      AS atrasados,
               SUM(estado = 'critico')       AS criticos,
               SUM(divida_total)             AS total_kz
             FROM vendedores
            WHERE divida_total > 0 AND estado != 'inativo'"
        );

        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
