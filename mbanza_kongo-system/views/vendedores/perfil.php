<?php // views/vendedores/perfil.php
$ini = strtoupper(substr($vendedor['nome'], 0, 2));
$estadoMap = [
  'regular'  => ['badge-regular',  '🟢 Regular'],
  'atrasado' => ['badge-atrasado', '🟡 Atrasado'],
  'critico'  => ['badge-critico',  '🔴 Crítico'],
  'inativo'  => ['badge-inativo',  '⚫ Inactivo'],
];
[$bc, $bl] = $estadoMap[$vendedor['estado']] ?? $estadoMap['regular'];
?>

<div class="row g-3">

  <!-- Sidebar de perfil -->
  <div class="col-12 col-lg-4">
    <div class="card-mmk mb-3">
      <div class="profile-banner"></div>
      <div style="padding:46px 20px 20px; position:relative;">
        <!-- Avatar -->
        <?php if ($vendedor['foto_path']): ?>
        <img src="<?= UPLOADS_URL . '/' . htmlspecialchars($vendedor['foto_path']) ?>"
             class="profile-avatar" alt="Foto">
        <?php else: ?>
        <div class="profile-avatar"><?= htmlspecialchars($ini) ?></div>
        <?php endif; ?>

        <div style="font-size:18px;font-weight:800;margin-top:4px;">
          <?= htmlspecialchars($vendedor['nome']) ?>
        </div>
        <div style="color:var(--text-muted);font-size:13px;">
          <?= htmlspecialchars($vendedor['categoria_nome'] ?? 'Sem categoria') ?>
        </div>
        <div class="mt-2">
          <span class="badge-status <?= $bc ?>"><?= $bl ?></span>
        </div>

        <div class="divider"></div>

        <div class="d-flex flex-column gap-2" style="font-size:13px;">
          <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-grid-3x3 text-green" style="width:18px;"></i>
            <span>Bancada <strong><?= htmlspecialchars($vendedor['bancada']) ?></strong></span>
          </div>
          <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-phone text-green" style="width:18px;"></i>
            <span><?= htmlspecialchars($vendedor['telefone']) ?></span>
          </div>
          <?php if ($vendedor['telefone2']): ?>
          <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-phone text-green" style="width:18px;"></i>
            <span><?= htmlspecialchars($vendedor['telefone2']) ?></span>
          </div>
          <?php endif; ?>
          <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-calendar3 text-green" style="width:18px;"></i>
            <span>Cadastrado em <?= formatarData($vendedor['criado_em'], 'M Y') ?></span>
          </div>
          <?php if ($vendedor['bi_cnh']): ?>
          <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-credit-card text-green" style="width:18px;"></i>
            <span>BI/CNH: <?= htmlspecialchars($vendedor['bi_cnh']) ?></span>
          </div>
          <?php endif; ?>
          <div class="d-flex gap-2 align-items-center">
            <i class="bi bi-cash-coin text-green" style="width:18px;"></i>
            <span>Taxa: <strong><?= formatarKwanza($vendedor['taxa_mensal']) ?>/mês</strong></span>
          </div>
        </div>

        <div class="divider"></div>

        <!-- KPIs rápidas -->
        <div class="row g-2 mb-3">
          <div class="col-6">
            <div class="report-metric">
              <div class="report-metric-val text-green">
                <?= formatarKwanza(array_sum(array_column($pagamentos, 'valor'))) ?>
              </div>
              <div class="report-metric-lbl">Total pago</div>
            </div>
          </div>
          <div class="col-6">
            <div class="report-metric">
              <div class="report-metric-val <?= $vendedor['divida_total'] > 0 ? 'text-red' : 'text-green' ?>">
                <?= formatarKwanza($vendedor['divida_total']) ?>
              </div>
              <div class="report-metric-lbl">Dívida</div>
            </div>
          </div>
        </div>

        <!-- QR Code -->
        <div style="text-align:center;">
          <div id="qr-vendor" style="display:inline-block;"></div>
          <div style="font-size:11.5px;font-family:var(--font-mono);color:var(--text-muted);margin-top:6px;">
            <?= htmlspecialchars($vendedor['codigo_qr']) ?>
          </div>
        </div>

        <div class="divider"></div>

        <!-- Acções -->
        <div class="d-flex gap-2 flex-wrap">
          <a href="<?= BASE_URL ?>/caixa?vendedor=<?= $vendedor['id'] ?>"
             class="btn-primary-mmk" style="flex:1;justify-content:center;">
            <i class="bi bi-cash"></i> Cobrar
          </a>
          <button class="btn-secondary-mmk" onclick="openModal('modal-editar')"
                  style="padding:10px 12px;">
            <i class="bi bi-pencil"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Histórico de pagamentos -->
  <div class="col-12 col-lg-8">
    <div class="card-mmk mb-3">
      <div class="card-header-mmk">
        <div>
          <div class="card-title-mmk">Histórico de Pagamentos</div>
          <div class="card-subtitle-mmk"><?= count($pagamentos) ?> registos encontrados</div>
        </div>
        <a href="<?= BASE_URL ?>/relatorios?vendedor=<?= $vendedor['id'] ?>"
           class="btn-secondary-mmk" style="padding:7px 12px;font-size:12px;">
          <i class="bi bi-download"></i> Exportar
        </a>
      </div>
      <div class="overflow-table">
        <table class="table-mmk">
          <thead>
            <tr>
              <th>Ref.</th>
              <th>Data</th>
              <th>Valor</th>
              <th>Tipo</th>
              <th>Operador</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($pagamentos)): ?>
            <tr>
              <td colspan="6" style="text-align:center;color:var(--text-muted);padding:24px;">
                Nenhum pagamento registado.
              </td>
            </tr>
            <?php else: foreach ($pagamentos as $p): ?>
            <tr>
              <td>
                <span class="fw-mono" style="font-size:11.5px;color:var(--text-muted);">
                  <?= htmlspecialchars($p['referencia']) ?>
                </span>
              </td>
              <td><?= formatarDataHora($p['criado_em']) ?></td>
              <td><strong class="fw-mono text-green"><?= formatarKwanza($p['valor']) ?></strong></td>
              <td>
                <span style="font-size:11.5px;background:var(--primary-lt);color:var(--primary);padding:2px 8px;border-radius:5px;">
                  <?= ucfirst($p['tipo_pagamento']) ?>
                </span>
              </td>
              <td style="color:var(--text-muted);"><?= htmlspecialchars($p['operador_nome']) ?></td>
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

    <!-- Dívidas activas -->
    <?php if (!empty($dividas)): ?>
    <div class="card-mmk">
      <div class="card-header-mmk">
        <div class="card-title-mmk">Dívidas Activas</div>
      </div>
      <div class="overflow-table">
        <table class="table-mmk">
          <thead>
            <tr>
              <th>Período</th>
              <th>Original</th>
              <th>Pendente</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($dividas as $d):
              $dsMap = [
                'pendente' => ['badge-critico',  '🔴 Pendente'],
                'parcial'  => ['badge-atrasado', '🟡 Parcial'],
                'quitada'  => ['badge-regular',  '🟢 Quitada'],
              ];
              [$dc, $dl] = $dsMap[$d['estado']] ?? $dsMap['pendente'];
            ?>
            <tr>
              <td><?= date('M/Y', strtotime($d['periodo_ref'])) ?></td>
              <td class="fw-mono"><?= formatarKwanza($d['valor_original']) ?></td>
              <td><strong class="fw-mono text-red"><?= formatarKwanza($d['valor_pendente']) ?></strong></td>
              <td><span class="badge-status <?= $dc ?>"><?= $dl ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Modal de edição -->
<div class="modal-overlay" id="modal-editar">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title">Editar Vendedor</div>
      <button class="modal-close" onclick="closeModal('modal-editar')">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <form action="<?= BASE_URL ?>/vendedores/<?= $vendedor['id'] ?>/editar"
          method="POST" data-ajax-form enctype="multipart/form-data">
      <?= csrfInput() ?>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label-mmk">Nome completo *</label>
            <input type="text" name="nome" class="form-control-mmk"
                   value="<?= htmlspecialchars($vendedor['nome']) ?>" required>
          </div>
          <div class="col-6">
            <label class="form-label-mmk">Bancada *</label>
            <input type="text" name="bancada" class="form-control-mmk"
                   value="<?= htmlspecialchars($vendedor['bancada']) ?>" required>
          </div>
          <div class="col-6">
            <label class="form-label-mmk">Telefone *</label>
            <input type="tel" name="telefone" class="form-control-mmk"
                   value="<?= htmlspecialchars($vendedor['telefone']) ?>" required>
          </div>
          <div class="col-12">
            <label class="form-label-mmk">Foto (opcional)</label>
            <input type="file" name="foto" class="form-control-mmk"
                   accept="image/jpeg,image/png,image/webp">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary-mmk"
                onclick="closeModal('modal-editar')">Cancelar</button>
        <button type="submit" class="btn-primary-mmk">
          <i class="bi bi-check-lg"></i> Guardar
        </button>
      </div>
    </form>
  </div>
</div>

<script>
// Gerar QR Code do vendedor
QRCode.toCanvas(
  document.createElement('canvas'),
  '<?= htmlspecialchars($vendedor['codigo_qr']) ?>',
  { width: 110, margin: 1 },
  (err, canvas) => {
    if (!err) document.getElementById('qr-vendor').appendChild(canvas);
  }
);
</script>
