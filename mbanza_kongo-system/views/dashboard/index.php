<?php
// views/dashboard/index.php
$labels = json_encode(array_column($dados_semana, 'label'));
$totais = json_encode(array_column($dados_semana, 'total'));
?>

<!-- KPIs -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon green"><i class="bi bi-cash-coin"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= number_format($hoje['total_val']/1000, 0) ?>K</div>
        <div class="kpi-label">Arrecadado hoje (Kz)</div>
        <div class="kpi-trend up"><i class="bi bi-arrow-up-short"></i><?= $hoje['total_cobr'] ?> cobranças</div>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon amber"><i class="bi bi-calendar3"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= number_format($mensal['total']/1000000, 1) ?>M</div>
        <div class="kpi-label">Total mensal (Kz)</div>
        <div class="kpi-trend up"><i class="bi bi-calendar-check"></i> <?= date('F Y') ?></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon blue"><i class="bi bi-people"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= $vendedores['total'] ?></div>
        <div class="kpi-label">Vendedores activos</div>
        <div class="kpi-trend up"><i class="bi bi-check-circle"></i> <?= $vendedores['regulares'] ?> regulares</div>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon red"><i class="bi bi-exclamation-circle"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= $vendedores['atrasados'] + $vendedores['criticos'] ?></div>
        <div class="kpi-label">Devedores activos</div>
        <div class="kpi-trend down">
          <i class="bi bi-exclamation-triangle"></i>
          <?= $vendedores['criticos'] ?> críticos · <?= formatarKwanza($dividas['total']) ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Gráficos -->
<div class="row g-3 mb-4">
  <div class="col-12 col-lg-8">
    <div class="card-mmk">
      <div class="card-header-mmk">
        <div>
          <div class="card-title-mmk">Arrecadação — Últimos 7 dias</div>
          <div class="card-subtitle-mmk">Valores em kwanza (Kz)</div>
        </div>
        <a href="<?= BASE_URL ?>/relatorios" class="btn-secondary-mmk" style="padding:6px 14px;font-size:12px;">
          <i class="bi bi-bar-chart"></i> Ver Relatórios
        </a>
      </div>
      <div class="card-body-mmk">
        <div class="chart-wrap"><canvas id="chartSemana"></canvas></div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-4">
    <div class="card-mmk">
      <div class="card-header-mmk">
        <div>
          <div class="card-title-mmk">Estado Geral</div>
          <div class="card-subtitle-mmk">Distribuição dos vendedores</div>
        </div>
      </div>
      <div class="card-body-mmk">
        <div class="chart-wrap" style="height:170px;"><canvas id="chartEstado"></canvas></div>
        <div class="mt-3 d-flex flex-column gap-2">
          <?php
          $itens = [
            ['Regular',  $vendedores['regulares'],  '#0A6E4F'],
            ['Atrasado', $vendedores['atrasados'],  '#F5A623'],
            ['Crítico',  $vendedores['criticos'],   '#D93025'],
          ];
          foreach ($itens as [$label, $val, $cor]):
          ?>
          <div class="d-flex justify-content-between align-items-center">
            <span style="font-size:12px;display:flex;align-items:center;gap:6px;">
              <span style="width:9px;height:9px;background:<?= $cor ?>;border-radius:50%;display:inline-block;"></span>
              <?= $label ?>
            </span>
            <strong class="fw-mono" style="font-size:13px;"><?= $val ?></strong>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Últimos Pagamentos -->
<div class="card-mmk">
  <div class="card-header-mmk">
    <div>
      <div class="card-title-mmk">Últimos Pagamentos</div>
      <div class="card-subtitle-mmk">Registos mais recentes</div>
    </div>
    <a href="<?= BASE_URL ?>/caixa" class="btn-primary-mmk" style="padding:8px 14px;font-size:12.5px;">
      <i class="bi bi-plus-lg"></i> Nova Cobrança
    </a>
  </div>
  <div class="overflow-table">
    <table class="table-mmk">
      <thead>
        <tr>
          <th>Vendedor</th>
          <th>Bancada</th>
          <th>Valor</th>
          <th>Tipo</th>
          <th>Hora</th>
          <th>Operador</th>
          <th>Estado</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentes)): ?>
        <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:28px;">
          Nenhum pagamento hoje ainda.
        </td></tr>
        <?php else: foreach ($recentes as $r):
          $ini = substr($r['vend_nome'],0,2);
          $estadoMap = [
            'regular'  => ['badge-regular',  '🟢 Regular'],
            'atrasado' => ['badge-atrasado', '🟡 Atrasado'],
            'critico'  => ['badge-critico',  '🔴 Crítico'],
          ];
          [$bc, $bl] = $estadoMap[$r['estado']] ?? ['badge-regular','🟢 Regular'];
        ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <?php if ($r['foto_path']): ?>
              <img src="<?= UPLOADS_URL . '/' . htmlspecialchars($r['foto_path']) ?>"
                   class="vendor-thumb" alt="">
              <?php else: ?>
              <div class="vendor-thumb initials"><?= htmlspecialchars(strtoupper($ini)) ?></div>
              <?php endif; ?>
              <span><?= htmlspecialchars($r['vend_nome']) ?></span>
            </div>
          </td>
          <td><span class="fw-mono"><?= htmlspecialchars($r['bancada']) ?></span></td>
          <td><strong class="fw-mono text-green"><?= formatarKwanza($r['valor']) ?></strong></td>
          <td><span style="font-size:12px;background:var(--primary-lt);color:var(--primary);padding:2px 8px;border-radius:6px;"><?= ucfirst($r['tipo_pagamento']) ?></span></td>
          <td style="color:var(--text-muted);"><?= date('H:i', strtotime($r['criado_em'])) ?></td>
          <td style="color:var(--text-muted);"><?= htmlspecialchars($r['op_nome']) ?></td>
          <td><span class="badge-status <?= $bc ?>"><?= $bl ?></span></td>
          <td>
            <button class="btn-icon" title="Reimprimir" onclick="window.print()">
              <i class="bi bi-printer"></i>
            </button>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function(){
  const verde = '#0A6E4F', ambar = '#F5A623', verm = '#D93025', lt = '#E6F5F0';
  const labels = <?= $labels ?>;
  const totais = <?= $totais ?>;

  // Gráfico semana
  new Chart(document.getElementById('chartSemana'), {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        label: 'Kz',
        data: totais,
        backgroundColor: lt,
        borderColor: verde,
        borderWidth: 2,
        borderRadius: 8,
        hoverBackgroundColor: verde,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false } },
        y: { grid: { color: '#F0F0F0' }, ticks: { callback: v => (v/1000)+'K' } }
      }
    }
  });

  // Gráfico estado
  new Chart(document.getElementById('chartEstado'), {
    type: 'doughnut',
    data: {
      labels: ['Regular','Atrasado','Crítico'],
      datasets: [{
        data: [<?= $vendedores['regulares'] ?>, <?= $vendedores['atrasados'] ?>, <?= $vendedores['criticos'] ?>],
        backgroundColor: [verde, ambar, verm],
        borderWidth: 0, hoverOffset: 4,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      cutout: '72%',
    }
  });
})();
</script>
