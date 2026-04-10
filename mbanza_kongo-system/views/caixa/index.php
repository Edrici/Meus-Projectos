<?php // views/caixa/index.php ?>

<div class="row g-3">

  <!-- Coluna esquerda: Scanner + Busca -->
  <div class="col-12 col-lg-5">

    <!-- QR + Busca -->
    <div class="card-mmk mb-3">
      <div class="card-header-mmk">
        <div class="card-title-mmk">
          <i class="bi bi-qr-code-scan me-2 text-green"></i>Identificar Vendedor
        </div>
      </div>
      <div class="card-body-mmk">
        <!-- QR Scan simulado -->
        <div class="qr-scan-box mb-3" id="qr-scan-area">
          <div class="qr-scan-icon"><i class="bi bi-qr-code-scan"></i></div>
          <p style="font-size:13.5px;font-weight:600;color:var(--text-main);margin:0;">
            Aguardando leitura de QR Code
          </p>
          <p style="font-size:12px;color:var(--text-muted);margin:4px 0 0;">
            Aponte o leitor ou use a busca abaixo
          </p>
        </div>
        <!-- Input QR (foco automático para leitor físico) -->
        <input type="text" id="qr-direct-input" style="opacity:0;position:absolute;width:1px;"
               placeholder="QR" autocomplete="off">

        <!-- Busca manual -->
        <label class="form-label-mmk">Busca manual</label>
        <div class="input-icon-wrap" style="position:relative;">
          <i class="bi bi-search"></i>
          <input type="text" id="caixa-search" class="form-control-mmk"
                 placeholder="Nome, nº de bancada ou código QR…"
                 autocomplete="off">
          <!-- Dropdown de sugestões -->
          <div id="search-suggestions" style="display:none;"></div>
        </div>
      </div>
    </div>

    <!-- Resumo do dia -->
    <div class="card-mmk">
      <div class="card-header-mmk">
        <div class="card-title-mmk">Resumo do Dia</div>
      </div>
      <div class="card-body-mmk">
        <div class="row g-2">
          <div class="col-6">
            <div class="report-metric">
              <div class="report-metric-val text-green fw-mono">
                <?= number_format($resumo['total_val']/1000, 0) ?>K
              </div>
              <div class="report-metric-lbl">Arrecadado (Kz)</div>
            </div>
          </div>
          <div class="col-6">
            <div class="report-metric">
              <div class="report-metric-val fw-mono"><?= $resumo['total_cobr'] ?></div>
              <div class="report-metric-lbl">Cobranças</div>
            </div>
          </div>
        </div>

        <!-- Últimas cobranças do operador -->
        <?php if (!empty($recentes)): ?>
        <div class="mt-3">
          <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.07em;margin-bottom:8px;">
            Minhas últimas cobranças
          </div>
          <?php foreach ($recentes as $r): ?>
          <div class="d-flex align-items-center justify-content-between py-2"
               style="border-bottom:1px solid var(--border);">
            <div>
              <div style="font-size:13px;font-weight:600;"><?= htmlspecialchars($r['vend_nome']) ?></div>
              <div style="font-size:11px;color:var(--text-muted);">
                <?= htmlspecialchars($r['bancada']) ?> · <?= date('H:i', strtotime($r['criado_em'])) ?>
              </div>
            </div>
            <strong class="fw-mono text-green" style="font-size:13px;">
              <?= formatarKwanza($r['valor']) ?>
            </strong>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Coluna direita: Dados do vendedor + Formulário + Factura -->
  <div class="col-12 col-lg-7">

    <!-- Empty state -->
    <div id="caixa-empty" class="card-mmk">
      <div class="card-body-mmk text-center py-5">
        <i class="bi bi-person-bounding-box"
           style="font-size:52px;color:var(--border);"></i>
        <p style="margin-top:14px;font-size:14.5px;font-weight:700;color:var(--text-muted);">
          Nenhum vendedor seleccionado
        </p>
        <p style="font-size:13px;color:var(--text-muted);">
          Use o QR Code ou a busca para iniciar a cobrança
        </p>
      </div>
    </div>

    <!-- Vendor card (visível após selecção) -->
    <div id="caixa-vendor-card" style="display:none;">
      <div class="card-mmk mb-3">
        <div class="card-body-mmk">
          <!-- Display do vendedor -->
          <div class="caixa-display mb-3">
            <div class="d-flex align-items-center gap-3" style="position:relative;z-index:1;">
              <div id="cv-avatar" style="width:56px;height:56px;border-radius:12px;background:rgba(255,255,255,.12);display:grid;place-items:center;font-size:22px;color:rgba(255,255,255,.7);flex-shrink:0;">
                <i class="bi bi-person-fill"></i>
              </div>
              <div>
                <div id="cv-nome"    style="font-size:17px;font-weight:800;color:#fff;">—</div>
                <div id="cv-bancada" style="font-size:13px;color:rgba(255,255,255,.6);">Bancada —</div>
                <div class="mt-1" id="cv-badge">
                  <span class="badge-status badge-regular">🟢 Regular</span>
                </div>
              </div>
              <div class="ms-auto text-end" style="position:relative;z-index:1;">
                <div style="font-size:10.5px;color:rgba(255,255,255,.5);">Dívida actual</div>
                <div id="cv-divida" style="font-size:20px;font-weight:800;font-family:var(--font-mono);color:#fff;">
                  0,00 Kz
                </div>
              </div>
            </div>
          </div>

          <!-- Formulário de pagamento -->
          <form id="form-pagamento"
                action="<?= BASE_URL ?>/caixa/registar"
                method="POST" data-ajax-form>
            <?= csrfInput() ?>
            <input type="hidden" name="vendedor_id" id="campo-vendedor-id" value="">

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label-mmk">Valor a cobrar (Kz) *</label>
                <input type="number" name="valor" id="campo-valor"
                       class="form-control-mmk"
                       placeholder="0"
                       min="1" step="0.01" required
                       style="font-size:20px;font-weight:700;font-family:var(--font-mono);">
                <!-- Sugestões rápidas -->
                <div class="mt-2 d-flex gap-2 flex-wrap">
                  <?php foreach ([1500,2500,3000,5000] as $v): ?>
                  <button type="button" class="btn-secondary-mmk"
                          style="padding:5px 12px;font-size:12px;"
                          onclick="document.getElementById('campo-valor').value=<?= $v ?>">
                    <?= number_format($v, 0, ',', '.') ?>
                  </button>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="col-12 col-sm-6">
                <label class="form-label-mmk">Tipo de pagamento</label>
                <select name="tipo_pagamento" class="form-control-mmk">
                  <option value="multicaixa">📱 Multicaixa Express</option>
                  <option value="dinheiro">💵 Dinheiro</option>
                  <option value="transferencia">🏦 Transferência</option>
                  <option value="outro">Outro</option>
                </select>
              </div>

              <div class="col-12 col-sm-6">
                <label class="form-label-mmk">Período de referência</label>
                <input type="month" name="periodo_ref"
                       class="form-control-mmk"
                       value="<?= date('Y-m') ?>">
              </div>

              <div class="col-12">
                <button type="submit" id="btn-registar"
                        class="btn-primary-mmk w-100"
                        style="justify-content:center;padding:13px;font-size:14.5px;">
                  <i class="bi bi-check-circle-fill"></i> Registar Pagamento
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Factura (visível após pagamento) -->
    <div id="receipt-container" style="display:none;">
      <div class="receipt-preview mx-auto">
        <div class="receipt-header">
          <div style="font-size:15px;font-weight:800;">MERCADO MBANZA KONGO</div>
          <div style="font-size:10px;color:var(--text-muted);">Sistema de Gestão · MMK v1.0</div>
          <div style="font-size:11px;margin-top:5px;" id="receipt-date">—</div>
        </div>
        <div class="receipt-row"><span>Vendedor</span><span id="r-nome" style="font-weight:600;">—</span></div>
        <div class="receipt-row"><span>Bancada</span><span id="r-bancada">—</span></div>
        <div class="receipt-row"><span>Pagamento</span><span id="r-tipo">—</span></div>
        <div class="receipt-row"><span>Operador</span>
          <span><?= htmlspecialchars(sessaoUsuario()['nome']) ?></span>
        </div>
        <div class="receipt-row"><span>Referência</span><span id="r-codigo" style="font-size:10px;">—</span></div>
        <div class="receipt-total">
          <span>TOTAL PAGO</span>
          <span id="r-valor" style="color:var(--primary);">—</span>
        </div>
        <div id="receipt-qr" style="text-align:center;margin-top:12px;"></div>
        <div class="receipt-footer">Obrigado! Guarde este comprovante.</div>
      </div>
      <div class="d-flex gap-2 mt-3 justify-content-center flex-wrap">
        <button class="btn-primary-mmk" onclick="window.print()">
          <i class="bi bi-printer"></i> Imprimir
        </button>
        <button class="btn-secondary-mmk" onclick="fecharFatura()">
          <i class="bi bi-plus-lg"></i> Nova Cobrança
        </button>
      </div>
    </div>

  </div><!-- /col -->
</div><!-- /row -->

<script>
// Após pagamento bem-sucedido — renderizar factura
document.getElementById('form-pagamento').addEventListener('mmk-success', (e) => {
  const d = e.detail;
  renderFatura(d);
});

function fecharFatura() {
  document.getElementById('receipt-container').style.display = 'none';
  document.getElementById('caixa-empty').style.display      = 'block';
  document.getElementById('caixa-vendor-card').style.display = 'none';
  document.getElementById('caixa-search').value = '';
  document.getElementById('campo-valor').value  = '';
  document.getElementById('campo-vendedor-id').value = '';
  // Refocar o input QR
  document.getElementById('qr-direct-input')?.focus();
}

// Input QR directo (leitor físico envia Enter automaticamente)
const qrDirectInput = document.getElementById('qr-direct-input');
qrDirectInput?.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') {
    const val = qrDirectInput.value.trim();
    if (val) {
      document.getElementById('caixa-search').value = val;
      buscarVendedor(val);
      qrDirectInput.value = '';
    }
  }
});

// Manter foco no input QR quando não há outro campo focado
document.addEventListener('click', (e) => {
  if (!e.target.closest('input, select, textarea, button')) {
    qrDirectInput?.focus();
  }
});
</script>
