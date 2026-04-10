<?php // views/relatorios/index.php ?>

<!-- Toolbar -->
<div class="d-flex flex-wrap gap-3 align-items-center mb-4">
  <div class="filter-tabs">
    <?php foreach (['mensal'=>'Mensal','diario'=>'Diário','devedores'=>'Devedores'] as $k=>$v): ?>
    <a href="?tipo=<?= $k ?>&mes=<?= urlencode($mes) ?>"
       class="filter-tab <?= $tipo === $k ? 'active' : '' ?>"><?= $v ?></a>
    <?php endforeach; ?>
  </div>
  <?php if ($tipo === 'mensal'): ?>
  <input type="month" id="mes-picker" value="<?= $mes ?>"
         class="form-control-mmk" style="width:160px;"
         onchange="location.href='?tipo=mensal&mes='+this.value">
  <?php endif; ?>
  <div class="ms-auto d-flex gap-2">
    <a href="?tipo=<?= $tipo ?>&mes=<?= urlencode($mes) ?>&formato=excel"
       class="btn-secondary-mmk">
      <i class="bi bi-file-earmark-excel"></i> Excel
    </a>
    <a href="?tipo=<?= $tipo ?>&mes=<?= urlencode($mes) ?>&formato=pdf&print=1"
       class="btn-secondary-mmk">
      <i class="bi bi-filetype-pdf"></i> PDF
    </a>
  </div>
</div>

<!-- Métricas de resumo -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="report-metric">
      <div class="report-metric-val text-green fw-mono">
        <?= number_format(($resumo['total_val'] ?? 0)/1000, 0) ?>K
      </div>
      <div class="report-metric-lbl">Total arrecadado (Kz)</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="report-metric">
      <div class="report-metric-val fw-mono"><?= $resumo['total_cobr'] ?? 0 ?></div>
      <div class="report-metric-lbl">Cobranças</div>
    </div>
  </div>
  <?php if (isset($resumo['vendedores'])): ?>
  <div class="col-6 col-md-3">
    <div class="report-metric">
      <div class="report-metric-val fw-mono"><?= $resumo['vendedores'] ?></div>
      <div class="report-metric-lbl">Vendedores que pagaram</div>
    </div>
  </div>
  <?php endif; ?>
  <?php if ($tipo === 'mensal' && !empty($porTipo)): ?>
  <div class="col-6 col-md-3">
    <div class="report-metric">
      <?php $multicaixa = array_sum(array_column(array_filter($porTipo, fn($r)=>$r['tipo_pagamento']==='multicaixa'), 'total')); ?>
      <div class="report-metric-val fw-mono" style="font-size:16px;">
        <?= number_format($multicaixa/1000, 0) ?>K
      </div>
      <div class="report-metric-lbl">Via Multicaixa (Kz)</div>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- Gráficos (relatório mensal) -->
<?php if ($tipo === 'mensal' && !empty($porDia)): ?>
<div class="row g-3 mb-4">
  <div class="col-12 col-lg-7">
    <div class="card-mmk">
      <div class="card-header-mmk">
        <div class="card-title-mmk">Arrecadação por Dia — <?= date('F Y', strtotime($mes.'-01')) ?></div>
      </div>
      <div class="card-body-mmk">
        <div class="chart-wrap">
          <canvas id="chartDias"></canvas>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-lg-5">
    <div class="card-mmk">
      <div class="card-header-mmk">
        <div class="card-title-mmk">Tipos de Pagamento</div>
      </div>
      <div class="card-body-mmk">
        <div class="chart-wrap" style="height:180px;">
          <canvas id="chartTipos"></canvas>
        </div>
        <div class="mt-3">
          <?php foreach ($porTipo as $t): ?>
          <div class="d-flex justify-content-between py-1" style="font-size:13px;border-bottom:1px solid var(--border);">
            <span><?= ucfirst($t['tipo_pagamento']) ?></span>
            <div>
              <span class="fw-mono"><?= formatarKwanza($t['total']) ?></span>
              <span style="color:var(--text-muted);font-size:11px;margin-left:8px;">(<?= $t['qtd'] ?>x)</span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Tabela de dados -->
<?php if ($tipo === 'diario' && !empty($pagamentos)): ?>
<div class="card-mmk">
  <div class="card-header-mmk">
    <div class="card-title-mmk">Cobranças do Período</div>
  </div>
  <div class="overflow-table">
    <table class="table-mmk">
      <thead>
        <tr>
          <th>Referência</th>
          <th>Vendedor</th>
          <th>Bancada</th>
          <th>Valor</th>
          <th>Tipo</th>
          <th>Operador</th>
          <th>Data/Hora</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pagamentos as $p): ?>
        <tr>
          <td class="fw-mono" style="font-size:11.5px;"><?= htmlspecialchars($p['referencia']) ?></td>
          <td><strong><?= htmlspecialchars($p['vend_nome']) ?></strong></td>
          <td class="fw-mono"><?= htmlspecialchars($p['bancada']) ?></td>
          <td><strong class="fw-mono text-green"><?= formatarKwanza($p['valor']) ?></strong></td>
          <td><?= ucfirst($p['tipo_pagamento']) ?></td>
          <td style="color:var(--text-muted);"><?= htmlspecialchars($p['op_nome']) ?></td>
          <td style="color:var(--text-muted);"><?= formatarDataHora($p['criado_em']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php elseif ($tipo === 'devedores' && !empty($devedores)): ?>
<div class="card-mmk">
  <div class="card-header-mmk">
    <div class="card-title-mmk">Lista de Devedores</div>
  </div>
  <div class="overflow-table">
    <table class="table-mmk">
      <thead>
        <tr>
          <th>Vendedor</th>
          <th>Bancada</th>
          <th>Categoria</th>
          <th>Dívida (Kz)</th>
          <th>Dias Atraso</th>
          <th>Estado</th>
          <th>Contacto</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($devedores as $d):
          $estadoMap = [
            'atrasado' => ['badge-atrasado','🟡 Atrasado'],
            'critico'  => ['badge-critico', '🔴 Crítico'],
          ];
          [$dc,$dl] = $estadoMap[$d['estado']] ?? ['badge-atrasado','🟡'];
        ?>
        <tr>
          <td><strong><?= htmlspecialchars($d['nome']) ?></strong></td>
          <td class="fw-mono"><?= htmlspecialchars($d['bancada']) ?></td>
          <td style="color:var(--text-muted);"><?= htmlspecialchars($d['categoria'] ?? '—') ?></td>
          <td><strong class="fw-mono text-red"><?= formatarKwanza($d['divida_total']) ?></strong></td>
          <td>
            <span class="fw-mono <?= $d['dias_atraso'] > 7 ? 'text-red' : 'text-amber' ?>">
              <?= $d['dias_atraso'] ?> dias
            </span>
          </td>
          <td><span class="badge-status <?= $dc ?>"><?= $dl ?></span></td>
          <td><?= htmlspecialchars($d['telefone']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<script>
<?php if ($tipo === 'mensal' && !empty($porDia)): ?>
(function(){
  const dias   = <?= json_encode(array_map(fn($r) => date('d', strtotime($r['dia'])), $porDia)) ?>;
  const totais = <?= json_encode(array_column($porDia, 'total')) ?>;
  const tipos  = <?= json_encode(array_column($porTipo, 'tipo_pagamento')) ?>;
  const vals   = <?= json_encode(array_column($porTipo, 'total')) ?>;
  const cores  = ['#0A6E4F','#F5A623','#1A6BD8','#9B59B6'];

  new Chart(document.getElementById('chartDias'), {
    type: 'line',
    data: {
      labels: dias,
      datasets: [{
        label: 'Kz',
        data: totais,
        borderColor: '#0A6E4F', backgroundColor: 'rgba(10,110,79,.07)',
        borderWidth: 2.5, fill: true, tension: 0.4,
        pointBackgroundColor: '#0A6E4F', pointRadius: 4,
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

  new Chart(document.getElementById('chartTipos'), {
    type: 'doughnut',
    data: {
      labels: tipos.map(t => t.charAt(0).toUpperCase() + t.slice(1)),
      datasets: [{ data: vals, backgroundColor: cores, borderWidth: 0, hoverOffset: 4 }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      cutout: '65%',
    }
  });
})();
<?php endif; ?>
</script>
