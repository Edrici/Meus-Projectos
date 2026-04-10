<?php // views/vendedores/form.php
$passo = (int)($_GET['passo'] ?? 1);
$passos = ['Dados', 'Foto', 'QR Code', 'Concluir'];
?>

<!-- Step Bar -->
<div class="card-mmk mb-4">
  <div class="card-body-mmk">
    <div class="step-bar">
      <?php foreach ($passos as $i => $nome):
        $n = $i + 1;
        $isDone   = $n < $passo;
        $isActive = $n === $passo;
        $cls = $isDone ? 'done' : ($isActive ? 'active' : '');
      ?>
      <div class="step-item">
        <div class="step-col">
          <div class="step-circle <?= $cls ?>">
            <?= $isDone ? '<i class="bi bi-check-lg"></i>' : $n ?>
          </div>
          <div class="step-label <?= $cls ?>"><?= $nome ?></div>
        </div>
        <?php if ($i < count($passos)-1): ?>
        <div class="step-connector <?= $isDone ? 'done' : '' ?>"></div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- PASSO 1: Dados Pessoais -->
<?php if ($passo === 1): ?>
<div class="card-mmk">
  <div class="card-header-mmk">
    <div>
      <div class="card-title-mmk">Dados Pessoais</div>
      <div class="card-subtitle-mmk">Preencha as informações do vendedor</div>
    </div>
  </div>
  <div class="card-body-mmk">
    <form method="POST" action="<?= BASE_URL ?>/vendedores/novo" id="form-dados"
          data-ajax-form enctype="multipart/form-data">
      <?= csrfInput() ?>
      <input type="hidden" name="_passo" value="dados">
      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Nome completo *</label>
          <input type="text" name="nome" class="form-control-mmk"
                 placeholder="Ex: Maria Antónia da Silva" required
                 value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Nº da Bancada *</label>
          <input type="text" name="bancada" class="form-control-mmk"
                 placeholder="Ex: B-042" required
                 value="<?= htmlspecialchars($_POST['bancada'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Categoria *</label>
          <select name="categoria_id" class="form-control-mmk" required>
            <option value="">Selecionar categoria</option>
            <?php foreach ($categorias as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Telefone principal *</label>
          <input type="tel" name="telefone" class="form-control-mmk"
                 placeholder="+244 9XX XXX XXX" required
                 value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Telefone alternativo</label>
          <input type="tel" name="telefone2" class="form-control-mmk"
                 placeholder="+244 9XX XXX XXX"
                 value="<?= htmlspecialchars($_POST['telefone2'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Nº do BI / CNH</label>
          <input type="text" name="bi_cnh" class="form-control-mmk"
                 placeholder="Nº de identificação"
                 value="<?= htmlspecialchars($_POST['bi_cnh'] ?? '') ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Taxa mensal (Kz)</label>
          <input type="number" name="taxa_mensal" class="form-control-mmk"
                 placeholder="<?= TAXA_PADRAO ?>" min="0" step="0.01"
                 value="<?= htmlspecialchars($_POST['taxa_mensal'] ?? TAXA_PADRAO) ?>">
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label-mmk">Foto (opcional)</label>
          <input type="file" name="foto" class="form-control-mmk"
                 accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="col-12">
          <label class="form-label-mmk">Observações</label>
          <textarea name="observacoes" class="form-control-mmk" rows="2"
                    placeholder="Notas sobre o vendedor…"><?= htmlspecialchars($_POST['observacoes'] ?? '') ?></textarea>
        </div>
        <div class="col-12 d-flex justify-content-end mt-2">
          <button type="submit" class="btn-primary-mmk">
            Próximo <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
// Ao sucesso do AJAX, avança para passo 2
document.getElementById('form-dados').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = this.querySelector('[type="submit"]');
  btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
  const res = await ajaxPost(this.action, new FormData(this));
  btn.disabled = false; btn.innerHTML = 'Próximo <i class="bi bi-arrow-right"></i>';
  if (res.sucesso) {
    // Guardar id e código QR em sessionStorage para próximos passos
    sessionStorage.setItem('mmk_novo_id',  res.dados.id);
    sessionStorage.setItem('mmk_novo_qr',  res.dados.codigo_qr);
    window.location.href = '<?= BASE_URL ?>/vendedores/novo?passo=2';
  } else {
    showToast(res.mensagem, 'error');
  }
});
</script>

<!-- PASSO 2: Captura de Foto -->
<?php elseif ($passo === 2): ?>
<div class="card-mmk">
  <div class="card-header-mmk">
    <div class="card-title-mmk">Captura de Foto</div>
    <div class="card-subtitle-mmk">Tire uma foto clara e de frente</div>
  </div>
  <div class="card-body-mmk">
    <div class="row g-4 align-items-start">
      <div class="col-12 col-md-7">
        <video id="webcam-video" style="display:none;width:100%;border-radius:10px;background:#000;"></video>
        <canvas id="webcam-canvas" style="display:none;"></canvas>
        <img id="photo-preview" alt="Preview" style="display:none;width:100%;border-radius:10px;">
        <div id="cam-placeholder" style="width:100%;height:240px;background:var(--body-bg);border-radius:10px;border:1px solid var(--border);display:grid;place-items:center;color:var(--text-muted);">
          <div style="text-align:center;">
            <i class="bi bi-camera-video" style="font-size:40px;display:block;margin-bottom:8px;"></i>
            Câmara não activada
          </div>
        </div>
        <div class="d-flex gap-2 mt-3 flex-wrap">
          <button id="btn-iniciar-cam" class="btn-secondary-mmk" onclick="iniciarCamera()">
            <i class="bi bi-camera-video"></i> Activar Câmara
          </button>
          <button id="btn-capturar" class="btn-primary-mmk" style="display:none;" onclick="capturarFoto()">
            <i class="bi bi-camera-fill"></i> Tirar Foto
          </button>
          <button id="btn-repetir" class="btn-secondary-mmk" style="display:none;" onclick="repetirFoto()">
            <i class="bi bi-arrow-counterclockwise"></i> Repetir
          </button>
        </div>
      </div>
      <div class="col-12 col-md-5">
        <div style="background:var(--body-bg);border-radius:10px;padding:16px;">
          <p style="font-size:13px;font-weight:700;margin-bottom:10px;">
            <i class="bi bi-info-circle text-green me-1"></i>Dicas:
          </p>
          <ul style="font-size:12.5px;color:var(--text-muted);line-height:1.9;padding-left:16px;margin:0;">
            <li>Boa iluminação frontal</li>
            <li>Fundo neutro</li>
            <li>Rosto visível e centrado</li>
            <li>Sem óculos escuros ou chapéu</li>
            <li>Expressão neutra</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="d-flex justify-content-between mt-4">
      <a href="?passo=1" class="btn-secondary-mmk">
        <i class="bi bi-arrow-left"></i> Voltar
      </a>
      <a href="?passo=3" class="btn-primary-mmk">
        Próximo <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</div>

<script>
// Quando câmara for activada, esconder placeholder
const origIniciar = iniciarCamera;
window.iniciarCamera = async function() {
  await origIniciar();
  document.getElementById('cam-placeholder')?.style.setProperty('display','none');
};
</script>

<!-- PASSO 3: QR Code -->
<?php elseif ($passo === 3): ?>
<div class="card-mmk">
  <div class="card-header-mmk">
    <div class="card-title-mmk">QR Code Gerado</div>
    <div class="card-subtitle-mmk">Código único de identificação</div>
  </div>
  <div class="card-body-mmk text-center py-4">
    <div id="qr-step3" style="display:inline-block;margin-bottom:14px;"></div>
    <div style="font-size:15px;font-weight:700;font-family:var(--font-mono);" id="qr-text-step3">
      A gerar…
    </div>
    <p style="font-size:12.5px;color:var(--text-muted);margin-top:6px;">
      Este código identifica o vendedor em todas as cobranças
    </p>
    <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
      <button class="btn-secondary-mmk" onclick="window.print()">
        <i class="bi bi-printer"></i> Imprimir QR
      </button>
    </div>
    <div class="d-flex justify-content-between mt-4">
      <a href="?passo=2" class="btn-secondary-mmk"><i class="bi bi-arrow-left"></i> Voltar</a>
      <a href="?passo=4" class="btn-primary-mmk">Concluir <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</div>
<script>
const codigoQR = sessionStorage.getItem('mmk_novo_qr') || 'MMK-XXXX';
document.getElementById('qr-text-step3').textContent = codigoQR;
QRCode.toCanvas(document.createElement('canvas'), codigoQR,
  { width: 160, margin: 2 }, (err, canvas) => {
    if (!err) document.getElementById('qr-step3').appendChild(canvas);
  }
);
</script>

<!-- PASSO 4: Concluído -->
<?php elseif ($passo === 4): ?>
<div class="card-mmk">
  <div class="card-body-mmk text-center py-5">
    <div style="width:80px;height:80px;background:var(--primary-lt);border-radius:50%;display:grid;place-items:center;font-size:36px;margin:0 auto 20px;color:var(--primary);">
      <i class="bi bi-check-circle-fill"></i>
    </div>
    <h2 style="font-size:20px;font-weight:800;">Vendedor Cadastrado!</h2>
    <p style="color:var(--text-muted);font-size:14px;margin:8px 0 24px;">
      O vendedor foi registado com sucesso no sistema Mercado MK.
    </p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= BASE_URL ?>/vendedores" class="btn-primary-mmk">
        <i class="bi bi-people"></i> Ver Vendedores
      </a>
      <a href="<?= BASE_URL ?>/vendedores/novo?passo=1" class="btn-secondary-mmk">
        <i class="bi bi-plus"></i> Novo Cadastro
      </a>
    </div>
  </div>
</div>
<script>
// Limpar dados temporários
sessionStorage.removeItem('mmk_novo_id');
sessionStorage.removeItem('mmk_novo_qr');
</script>
<?php endif; ?>
