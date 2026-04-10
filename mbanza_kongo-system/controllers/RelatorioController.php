<?php
// ============================================================
//  controllers/RelatorioController.php
//  Dashboard KPIs, relatórios diário/mensal/devedores,
//  exportação PDF e Excel (hooks)
// ============================================================

class RelatorioController
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        exigirLogin();
    }

    // ── GET /relatorios ──────────────────────────────────────
    public function index(): void
    {
        $tipo    = limpar($_GET['tipo'] ?? 'mensal');   // diario|mensal|devedores
        $mes     = limpar($_GET['mes']  ?? date('Y-m')); // Ex: 2026-04
        $dataIni = limpar($_GET['data_ini'] ?? date('Y-m-01'));
        $dataFim = limpar($_GET['data_fim'] ?? date('Y-m-d'));

        $dados = match ($tipo) {
            'diario'    => $this->relatorioDiario($dataIni, $dataFim),
            'devedores' => $this->relatorioDevedores(),
            default     => $this->relatorioMensal($mes),
        };

        renderLayout('relatorios.index', array_merge($dados, [
            'titulo'   => 'Relatórios',
            'tipo'     => $tipo,
            'mes'      => $mes,
            'data_ini' => $dataIni,
            'data_fim' => $dataFim,
        ]));
    }

    // ── GET /api/dashboard/kpis ──────────────────────────────
    public function kpisAPI(): void
    {
        header('Content-Type: application/json');
        echo json_encode($this->kpis(), JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── GET /api/dashboard/grafico-semana ────────────────────
    public function graficoSemanaAPI(): void
    {
        header('Content-Type: application/json');

        $rows = $this->db->fetchAll(
            "SELECT DATE(criado_em) AS dia,
                    COALESCE(SUM(valor), 0) AS total
               FROM pagamentos
              WHERE criado_em >= CURDATE() - INTERVAL 6 DAY
                AND anulado = 0
           GROUP BY DATE(criado_em)
           ORDER BY dia ASC"
        );

        // Preencher dias sem dados
        $map = [];
        foreach ($rows as $r) $map[$r['dia']] = (float)$r['total'];

        $resultado = [];
        for ($i = 6; $i >= 0; $i--) {
            $dia = date('Y-m-d', strtotime("-$i days"));
            $resultado[] = [
                'dia'   => date('d/m', strtotime($dia)),
                'total' => $map[$dia] ?? 0,
            ];
        }

        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── GET /api/dashboard/grafico-mensal ────────────────────
    public function graficoMensalAPI(): void
    {
        header('Content-Type: application/json');

        $rows = $this->db->fetchAll(
            "SELECT DATE_FORMAT(criado_em, '%Y-%m') AS mes,
                    COALESCE(SUM(valor), 0) AS total
               FROM pagamentos
              WHERE criado_em >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
                AND anulado = 0
           GROUP BY mes
           ORDER BY mes ASC"
        );

        echo json_encode($rows, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── GET /relatorios/exportar?formato=pdf|excel ───────────
    public function exportar(): void
    {
        $formato = limpar($_GET['formato'] ?? 'pdf');
        $tipo    = limpar($_GET['tipo']    ?? 'mensal');
        $mes     = limpar($_GET['mes']     ?? date('Y-m'));

        $dados = match ($tipo) {
            'diario'    => $this->relatorioDiario(date('Y-m-d'), date('Y-m-d')),
            'devedores' => $this->relatorioDevedores(),
            default     => $this->relatorioMensal($mes),
        };

        if ($formato === 'excel') {
            $this->exportarExcel($dados, $tipo, $mes);
        } else {
            $this->exportarPDF($dados, $tipo, $mes);
        }
    }

    // ── PRIVADO: KPIs para o Dashboard ──────────────────────
    private function kpis(): array
    {
        $hoje = $this->db->fetchOne(
            "SELECT COALESCE(SUM(valor),0) AS total
               FROM pagamentos
              WHERE DATE(criado_em) = CURDATE() AND anulado = 0"
        );

        $mensal = $this->db->fetchOne(
            "SELECT COALESCE(SUM(valor),0) AS total
               FROM pagamentos
              WHERE YEAR(criado_em) = YEAR(CURDATE())
                AND MONTH(criado_em) = MONTH(CURDATE())
                AND anulado = 0"
        );

        $vendedores = $this->db->fetchOne(
            "SELECT
               COUNT(*) AS total,
               SUM(estado = 'regular')  AS regulares,
               SUM(estado = 'atrasado') AS atrasados,
               SUM(estado = 'critico')  AS criticos
             FROM vendedores WHERE estado != 'inativo'"
        );

        $dividas = $this->db->fetchOne(
            "SELECT COALESCE(SUM(divida_total),0) AS total
               FROM vendedores
              WHERE divida_total > 0 AND estado != 'inativo'"
        );

        return [
            'arrecadado_hoje'   => (float)$hoje['total'],
            'arrecadado_mensal' => (float)$mensal['total'],
            'total_vendedores'  => (int)$vendedores['total'],
            'regulares'         => (int)$vendedores['regulares'],
            'atrasados'         => (int)$vendedores['atrasados'],
            'criticos'          => (int)$vendedores['criticos'],
            'total_dividas'     => (float)$dividas['total'],
        ];
    }

    // ── PRIVADO: Relatório mensal ────────────────────────────
    private function relatorioMensal(string $mes): array
    {
        $dataIni = $mes . '-01';
        $dataFim = date('Y-m-t', strtotime($dataIni));

        $resumo = $this->db->fetchOne(
            "SELECT
               COUNT(*)                    AS total_cobr,
               COALESCE(SUM(valor), 0)     AS total_val,
               COUNT(DISTINCT vendedor_id) AS vendedores
             FROM pagamentos
            WHERE criado_em BETWEEN ? AND ? AND anulado = 0",
            [$dataIni . ' 00:00:00', $dataFim . ' 23:59:59']
        );

        $porTipo = $this->db->fetchAll(
            "SELECT tipo_pagamento, COUNT(*) AS qtd, SUM(valor) AS total
               FROM pagamentos
              WHERE criado_em BETWEEN ? AND ? AND anulado = 0
           GROUP BY tipo_pagamento",
            [$dataIni . ' 00:00:00', $dataFim . ' 23:59:59']
        );

        $porDia = $this->db->fetchAll(
            "SELECT DATE(criado_em) AS dia, COUNT(*) AS qtd, SUM(valor) AS total
               FROM pagamentos
              WHERE criado_em BETWEEN ? AND ? AND anulado = 0
           GROUP BY DATE(criado_em)
           ORDER BY dia ASC",
            [$dataIni . ' 00:00:00', $dataFim . ' 23:59:59']
        );

        return compact('resumo', 'porTipo', 'porDia');
    }

    // ── PRIVADO: Relatório diário ────────────────────────────
    private function relatorioDiario(string $ini, string $fim): array
    {
        $pagamentos = $this->db->fetchAll(
            "SELECT p.referencia, p.valor, p.tipo_pagamento, p.criado_em,
                    v.nome AS vend_nome, v.bancada, u.nome AS op_nome
               FROM pagamentos p
               JOIN vendedores v ON v.id = p.vendedor_id
               JOIN usuarios   u ON u.id = p.operador_id
              WHERE DATE(p.criado_em) BETWEEN ? AND ? AND p.anulado = 0
           ORDER BY p.criado_em DESC",
            [$ini, $fim]
        );

        $resumo = [
            'total_cobr' => count($pagamentos),
            'total_val'  => array_sum(array_column($pagamentos, 'valor')),
        ];

        return compact('pagamentos', 'resumo');
    }

    // ── PRIVADO: Relatório de devedores ──────────────────────
    private function relatorioDevedores(): array
    {
        $devedores = $this->db->fetchAll(
            "SELECT v.id, v.nome, v.bancada, v.telefone, v.divida_total,
                    v.estado, v.ultimo_pagamento,
                    DATEDIFF(CURDATE(), COALESCE(v.ultimo_pagamento, v.criado_em)) AS dias_atraso,
                    c.nome AS categoria
               FROM vendedores v
          LEFT JOIN categorias c ON c.id = v.categoria_id
              WHERE v.divida_total > 0 AND v.estado != 'inativo'
           ORDER BY v.estado DESC, v.divida_total DESC"
        );

        $resumo = [
            'total_cobr' => count($devedores),
            'total_val'  => array_sum(array_column($devedores, 'divida_total')),
        ];

        return ['devedores' => $devedores, 'resumo' => $resumo, 'pagamentos' => []];
    }

    // ── PRIVADO: Exportar CSV/Excel simples ──────────────────
    private function exportarExcel(array $dados, string $tipo, string $mes): void
    {
        $filename = "relatorio_{$tipo}_{$mes}.csv";
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');

        $out = fopen('php://output', 'w');
        // BOM para Excel reconhecer UTF-8
        fputs($out, "\xEF\xBB\xBF");

        if ($tipo === 'devedores' && !empty($dados['devedores'])) {
            fputcsv($out, ['Nome','Bancada','Categoria','Dívida (Kz)','Estado','Último Pagamento','Telefone'], ';');
            foreach ($dados['devedores'] as $r) {
                fputcsv($out, [
                    $r['nome'], $r['bancada'], $r['categoria'] ?? '',
                    number_format($r['divida_total'], 2, ',', '.'),
                    strtoupper($r['estado']),
                    $r['ultimo_pagamento'] ? formatarData($r['ultimo_pagamento']) : '—',
                    $r['telefone'],
                ], ';');
            }
        } elseif (!empty($dados['pagamentos'])) {
            fputcsv($out, ['Referência','Vendedor','Bancada','Valor (Kz)','Tipo','Operador','Data'], ';');
            foreach ($dados['pagamentos'] as $r) {
                fputcsv($out, [
                    $r['referencia'],
                    $r['vend_nome'],
                    $r['bancada'],
                    number_format($r['valor'], 2, ',', '.'),
                    $r['tipo_pagamento'],
                    $r['op_nome'],
                    formatarDataHora($r['criado_em']),
                ], ';');
            }
        }

        fclose($out);
        exit;
    }

    // ── PRIVADO: Exportar PDF (requer mPDF ou DOMPDF instalado)
    private function exportarPDF(array $dados, string $tipo, string $mes): void
    {
        // Hook: integrar biblioteca PDF (mPDF recomendado)
        // composer require mpdf/mpdf
        // $mpdf = new \Mpdf\Mpdf(['format' => 'A4']);
        // $html = $this->renderPDFTemplate($dados, $tipo, $mes);
        // $mpdf->WriteHTML($html);
        // $mpdf->Output("relatorio_{$tipo}_{$mes}.pdf", 'D');

        // Fallback: redirecionar para versão imprimível em HTML
        $params = http_build_query([
            'tipo'   => $tipo,
            'mes'    => $mes,
            'print'  => 1,
        ]);
        header('Location: ' . BASE_URL . '/relatorios?' . $params);
        exit;
    }
}
