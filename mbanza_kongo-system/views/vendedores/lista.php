<?php // views/vendedores/lista.php ?>

<!-- Toolbar -->
<div class="d-flex flex-wrap gap-3 align-items-center mb-4">
  <div class="filter-tabs">
    <?php
    $filtros = [
      ''         => 'Todos',
      'regular'  => '🟢 Regulares',
      'atrasado' => '🟡 Atrasados',
      'critico'  => '🔴 Críticos',
    ];
    foreach ($filtros as $val => $label):
    ?>
    <a href="?estado=<?= $val ?>&busca=<?= urlencode($filtro_busca) ?>"
       class="filter-tab <?= $filtro_estado === $val ? 'active' : '' ?>">
      <?= $label ?>
    </a>
    <?php endforeach; ?>
  </div>

  <div class="ms-auto d-flex gap-2 flex-wrap">
    <!-- Busca -->
    <form method="GET" style="display:flex;gap:8px;align-items:center;">
      <input type="hidden" name="estado" value="<?= htmlspecialchars($filtro_estado) ?>">
      <div class="input-icon-wrap">
        <i class="bi bi-search"></i>
        <input type="text" name="busca" class="form-control-mmk"
               value="<?= htmlspecialchars($filtro_busca) ?>"
               placeholder="Nome, bancada, QR Code…"
               style="width:210px;">
      </div>
      <button type="submit" class="btn-secondary-mmk" style="padding:10px 12px;">
        <i class="bi bi-search"></i>
      </button>
    </form>
    <a href="<?= BASE_URL ?>/vendedores/novo" class="btn-primary-mmk">
      <i class="bi bi-person-plus"></i> Cadastrar
    </a>
  </div>
</div>

<!-- Tabela -->
<div class="card-mmk">
  <div class="overflow-table">
    <table class="table-mmk">
      <thead>
        <tr>
          <th>Foto</th>
          <th>Nome</th>
          <th>Bancada</th>
          <th>Categoria</th>
          <th>Telefone</th>
          <th>Último Pag.</th>
          <th>Estado</th>
          <th>Dívida</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($vendedores)): ?>
        <tr>
          <td colspan="9" style="text-align:center;color:var(--text-muted);padding:32px;">
            <i class="bi bi-people" style="font-size:32px;display:block;margin-bottom:8px;"></i>
            Nenhum vendedor encontrado.
          </td>
        </tr>
        <?php else: foreach ($vendedores as $v):
          $ini = strtoupper(substr($v['nome'], 0, 2));
          $estadoMap = [
            'regular'  => ['badge-regular',  '🟢 Regular'],
            'atrasado' => ['badge-atrasado', '🟡 Atrasado'],
            'critico'  => ['badge-critico',  '🔴 Crítico'],
            'inativo'  => ['badge-inativo',  '⚫ Inactivo'],
          ];
          [$bc, $bl] = $estadoMap[$v['estado']] ?? $estadoMap['regular'];
        ?>
        <tr>
          <td>
            <?php if ($v['foto_path']): ?>
            <img src="<?= UPLOADS_URL . '/' . htmlspecialchars($v['foto_path']) ?>"
                 class="vendor-thumb" alt="">
            <?php else: ?>
            <div class="vendor-thumb initials"><?= htmlspecialchars($ini) ?></div>
            <?php endif; ?>
          </td>
          <td>
            <strong><?= htmlspecialchars($v['nome']) ?></strong>
            <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($v['codigo_qr']) ?></div>
          </td>
          <td><span class="fw-mono"><?= htmlspecialchars($v['bancada']) ?></span></td>
          <td style="color:var(--text-muted);"><?= htmlspecialchars($v['categoria_nome'] ?? '—') ?></td>
          <td><?= htmlspecialchars($v['telefone']) ?></td>
          <td style="color:var(--text-muted);">
            <?= $v['ultimo_pagamento'] ? formatarData($v['ultimo_pagamento']) : '—' ?>
          </td>
          <td><span class="badge-status <?= $bc ?>"><?= $bl ?></span></td>
          <td>
            <?php if ($v['divida_total'] > 0): ?>
            <strong class="fw-mono text-red"><?= formatarKwanza($v['divida_total']) ?></strong>
            <?php else: ?>
            <span style="color:var(--text-muted);">—</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex gap-1">
              <a href="<?= BASE_URL ?>/vendedores/<?= $v['id'] ?>"
                 class="btn-icon" title="Ver perfil">
                <i class="bi bi-eye"></i>
              </a>
              <a href="<?= BASE_URL ?>/caixa?vendedor=<?= $v['id'] ?>"
                 class="btn-icon" title="Cobrar">
                <i class="bi bi-cash"></i>
              </a>
              <button class="btn-icon danger"
                      title="Inactivar"
                      data-confirm="Tem a certeza que deseja inactivar este vendedor?"
                      onclick="inativarVendedor(<?= $v['id'] ?>)">
                <i class="bi bi-person-x"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Paginação -->
  <?php if ($paginacao['total_paginas'] > 1): ?>
  <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
    <span style="font-size:13px;color:var(--text-muted);">
      Mostrando <?= $paginacao['offset'] + 1 ?>–<?= min($paginacao['offset'] + $paginacao['por_pagina'], $paginacao['total']) ?>
      de <?= $paginacao['total'] ?> vendedores
    </span>
    <div class="paginacao">
      <?php if ($paginacao['tem_anterior']): ?>
      <a href="?pagina=<?= $paginacao['pagina_atual'] - 1 ?>&estado=<?= urlencode($filtro_estado) ?>&busca=<?= urlencode($filtro_busca) ?>"
         class="page-btn"><i class="bi bi-chevron-left"></i></a>
      <?php endif; ?>

      <?php for ($p = 1; $p <= $paginacao['total_paginas']; $p++): ?>
      <a href="?pagina=<?= $p ?>&estado=<?= urlencode($filtro_estado) ?>&busca=<?= urlencode($filtro_busca) ?>"
         class="page-btn <?= $p === $paginacao['pagina_atual'] ? 'active' : '' ?>">
        <?= $p ?>
      </a>
      <?php endfor; ?>

      <?php if ($paginacao['tem_proxima']): ?>
      <a href="?pagina=<?= $paginacao['pagina_atual'] + 1 ?>&estado=<?= urlencode($filtro_estado) ?>&busca=<?= urlencode($filtro_busca) ?>"
         class="page-btn"><i class="bi bi-chevron-right"></i></a>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
async function inativarVendedor(id) {
  if (!confirm('Inactivar este vendedor?')) return;
  const fd = new FormData();
  fd.append('<?= CSRF_TOKEN_NAME ?>', '<?= gerarCsrfToken() ?>');
  const res = await ajaxPost(`<?= BASE_URL ?>/vendedores/${id}/inativar`, fd);
  if (res.sucesso) {
    showToast(res.mensagem, 'success');
    setTimeout(() => location.reload(), 800);
  } else {
    showToast(res.mensagem, 'error');
  }
}
</script>
