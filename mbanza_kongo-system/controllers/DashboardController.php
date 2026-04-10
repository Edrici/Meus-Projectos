<?php
// ============================================================
//  controllers/DashboardController.php
//  Página inicial com KPIs e gráficos
// ============================================================

class DashboardController
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        exigirLogin();
    }

    // ── GET /dashboard ───────────────────────────────────────
    public function index(): void
    {
        // KPIs
        $hoje = $this->db->fetchOne(
            "SELECT
               COALESCE(SUM(valor), 0)       AS total_val,
               COUNT(*)                      AS total_cobr,
               COUNT(DISTINCT vendedor_id)   AS vendedores_pagaram
             FROM pagamentos
            WHERE DATE(criado_em) = CURDATE() AND anulado = 0"
        );

        $mensal = $this->db->fetchOne(
            "SELECT COALESCE(SUM(valor), 0) AS total
               FROM pagamentos
              WHERE YEAR(criado_em)  = YEAR(CURDATE())
                AND MONTH(criado_em) = MONTH(CURDATE())
                AND anulado = 0"
        );

        $vendedores = $this->db->fetchOne(
            "SELECT
               COUNT(*)                      AS total,
               SUM(estado = 'regular')       AS regulares,
               SUM(estado = 'atrasado')      AS atrasados,
               SUM(estado = 'critico')       AS criticos
             FROM vendedores WHERE estado != 'inativo'"
        );

        $dividas = $this->db->fetchOne(
            "SELECT COALESCE(SUM(divida_total), 0) AS total
               FROM vendedores
              WHERE divida_total > 0 AND estado != 'inativo'"
        );

        // Últimos 7 dias (para gráfico)
        $semana = $this->db->fetchAll(
            "SELECT DATE(criado_em) AS dia,
                    COALESCE(SUM(valor), 0) AS total
               FROM pagamentos
              WHERE criado_em >= CURDATE() - INTERVAL 6 DAY AND anulado = 0
           GROUP BY DATE(criado_em)
           ORDER BY dia ASC"
        );

        // Preencher dias sem dados
        $mapaS = [];
        foreach ($semana as $r) $mapaS[$r['dia']] = (float)$r['total'];
        $dadosSemana = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i days"));
            $dadosSemana[] = [
                'label' => date('D', strtotime($d)), // Seg, Ter…
                'total' => $mapaS[$d] ?? 0,
            ];
        }

        // Últimos 10 pagamentos
        $recentes = $this->db->fetchAll(
            "SELECT p.id, p.referencia, p.valor, p.tipo_pagamento, p.criado_em,
                    v.nome AS vend_nome, v.bancada, v.estado, v.foto_path,
                    u.nome AS op_nome
               FROM pagamentos p
               JOIN vendedores v ON v.id = p.vendedor_id
               JOIN usuarios   u ON u.id = p.operador_id
              WHERE p.anulado = 0
           ORDER BY p.criado_em DESC
              LIMIT 10"
        );

        renderLayout('dashboard.index', [
            'titulo'       => 'Dashboard',
            'hoje'         => $hoje,
            'mensal'       => $mensal,
            'vendedores'   => $vendedores,
            'dividas'      => $dividas,
            'dados_semana' => $dadosSemana,
            'recentes'     => $recentes,
        ]);
    }
}
