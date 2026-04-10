<?php // views/dividas/index.php ?>

<!-- KPIs -->
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon amber"><i class="bi bi-exclamation-circle"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= (int)($kpis['atrasados'] ?? 0) ?></div>
        <div class="kpi-label">Atrasados (1–<?= DIAS_CRITICO ?> dias)</div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon red"><i class="bi bi-exclamation-triangle"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= (int)($kpis['criticos'] ?? 0) ?></div>
        <div class="kpi-label">Críticos (+<?= DIAS_CRITICO ?> dias)</div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon amber"><i class="bi bi-currency-exchange"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= number_format(($kpis['total_kz'] ?? 0)/1000, 0) ?>K</div>
        <div class="kpi-label">Total em dívidas (Kz)</div>
      </div>
    </div>
  </div>
</div>

<!-- Filtros + Acções -->
<div class="d-flex flex-wrap gap-3 align-items-center mb-4">
  <div class="filter-tabs">
    <a href="?estado=" class="filter-tab <?= $filtro === '' ? 'active' : '' ?>">Todos</a>
    <a href="?estado=atrasado" class="filter-tab <?= $filtro === 'atrasado' ? 'active' : '' ?>">🟡 Atrasados</a>
    <a href="?estado=critico"  class="filter-tab <?= $filtro === 'critico'  ? 'active' : '' ?>">🔴 Críticos</a>
  </div>
  <?php if (sessaoUsuario()['perfil'] === 'admin'): ?>
  <div class="ms-auto d-flex gap-2">
    <button class="btn-secondary-mmk"
            data-confirm="Gerar dívidas mensais para todos os vendedores?"
            onclick="gerarDividasMensal()">
      <i class="bi bi-calendar-plus"></i> Gerar Dívidas Mensais
    </button>
    <button class="btn-secondary-mmk" onclick="actualizarEstados()">
      <i class="bi bi-arrow-clockwise"></i> Actualizar Estados
    </button>
    <a href="<?= BASE_URL ?>/relatorios?tipo=devedores"
       class="btn-secondary-mmk">
      <i class="bi bi-download"></i> Exportar
    </a>
  </div>
  <?php endif; ?>
</div>

<!-- Tabela -->
<div class="card-mmk">
  <div class="overflow-table">
    <table class="table-mmk">
      <thead>
        <tr>
          <th>Vendedor</th>
          <th>Bancada</th>
          <th>Dívida (Kz)</th>
          <th style="min-width:140px;">% do Limite</th>
          <th>Dias Atraso</th>
          <th>Último Pag.</th>
          <th>Estado</th>
          <th>Contacto</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($devedores)): ?>
        <tr>
          <td colspan="9" style="text-align:center;color:var(--text-muted);padding:32px;">
            <i class="bi bi-check-circle" style="font-size:32px;display:block;color:var(--success);margin-bottom:8px;"></i>
            Nenhum devedor encontrado. Todos em dia!
          </td>
        </tr>
        <?php else: foreach ($devedores as $d):
          $pct = min(100, $d['taxa_mensal'] > 0
            ? round(($d['divida_total'] / $d['taxa_mensal']) * 100)
            : 100);
          $barCor = $pct >= 100 ? 'var(--danger)'
                  : ($pct >= 50 ? 'var(--warning)' : 'var(--accent)');
          $estadoMap = [
            'atrasado' => ['badge-atrasado','🟡 Atrasado'],
            'critico'  => ['badge-critico', '🔴 Crítico'],
          ];
          [$bc,$bl] = $estadoMap[$d['estado']] ?? $estadoMap['atrasado'];
        ?>
        <tr>
          <td>
            <strong><?= htmlspecialchars($d['nome']) ?></strong>
            <?php if ($d['categoria']): ?>
            <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($d['categoria']) ?></div>
            <?php endif; ?>
          </td>
          <td class="fw-mono"><?= htmlspecialchars($d['bancada']) ?></td>
          <td><strong class="fw-mono text-red"><?= formatarKwanza($d['divida_total']) ?></strong></td>
          <td>
            <div style="font-size:11px;color:<?= $pct >= 100 ? 'var(--danger)' : 'var(--text-muted)' ?>;margin-bottom:2px;">
              <?= $pct ?>%
            </div>
            <div class="debt-bar-wrap" style="width:120px;">
              <div class="debt-bar-fill" style="width:<?= $pct ?>%;background:<?= $barCor ?>;"></div>
            </div>
          </td>
          <td>
            <span class="fw-mono <?= $d['dias_atraso'] >= DIAS_CRITICO ? 'text-red' : 'text-amber' ?>">
              <?= $d['dias_atraso'] ?>d
            </span>
          </td>
          <td style="color:var(--text-muted);">
            <?= $d['ultimo_pagamento'] ? formatarData($d['ultimo_pagamento']) : '—' ?>
          </td>
          <td><span class="badge-status <?= $bc ?>"><?= $bl ?></span></td>
          <td style="color:var(--text-muted);font-size:12.5px;"><?= htmlspecialchars($d['telefone']) ?></td>
          <td>
            <div class="d-flex gap-1">
              <a href="<?= BASE_URL ?>/caixa?vendedor=<?= $d['id'] ?>"
                 class="btn-icon" title="Cobrar">
                <i class="bi bi-cash"></i>
              </a>
              <a href="<?= BASE_URL ?>/vendedores/<?= $d['id'] ?>"
                 class="btn-icon" title="Ver perfil">
                <i class="bi bi-eye"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
async function gerarDividasMensal() {
  if (!confirm('Gerar dívidas mensais para todos os vendedores sem pagamento este mês?')) return;
  const fd = new FormData();
  fd.append('<?= CSRF_TOKEN_NAME ?>', '<?= gerarCsrfToken() ?>');
  const res = await ajaxPost('<?= BASE_URL ?>/dividas/gerar-mensal', fd);
  showToast(res.mensagem, res.sucesso ? 'success' : 'error');
  if (res.sucesso) setTimeout(() => location.reload(), 900);
}

async function actualizarEstados() {
  const fd = new FormData();
  fd.append('<?= CSRF_TOKEN_NAME ?>', '<?= gerarCsrfToken() ?>');
  const res = await ajaxPost('<?= BASE_URL ?>/cron/atualizar-estados', fd);
  showToast(res.mensagem, res.sucesso ? 'success' : 'error');
  if (res.sucesso) setTimeout(() => location.reload(), 900);
}
</script>
