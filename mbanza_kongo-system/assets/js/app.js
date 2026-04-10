// ============================================================
//  assets/js/app.js
//  Lógica frontend: sidebar, caixa AJAX, toasts, QR, utils
// ============================================================

const BASE_URL = document.querySelector('meta[name="base-url"]')?.content
              ?? window.location.origin;

// ══════════════════════════════════════
//  SIDEBAR TOGGLE
// ══════════════════════════════════════
const sidebar = document.getElementById('sidebar');
const header  = document.getElementById('header');
const main    = document.getElementById('main');

document.getElementById('sidebar-toggle')?.addEventListener('click', () => {
  const collapsed = sidebar.classList.toggle('collapsed');
  header.classList.toggle('shifted', collapsed);
  main.classList.toggle('shifted', collapsed);
  localStorage.setItem('mmk_sidebar', collapsed ? '1' : '0');
});

// Restaurar estado do sidebar
if (localStorage.getItem('mmk_sidebar') === '1' && sidebar) {
  sidebar.classList.add('collapsed');
  header?.classList.add('shifted');
  main?.classList.add('shifted');
}

// ══════════════════════════════════════
//  TOAST NOTIFICATIONS
// ══════════════════════════════════════
function showToast(msg, type = 'success') {
  const icons = {
    success: 'bi-check-circle-fill',
    error:   'bi-x-circle-fill',
    warning: 'bi-exclamation-triangle-fill',
    info:    'bi-info-circle-fill',
  };
  const toast = document.createElement('div');
  toast.className = `toast-mmk ${type}`;
  toast.innerHTML = `<i class="bi ${icons[type] || icons.success}"></i> ${msg}`;

  const container = document.getElementById('toast-container');
  if (!container) return;
  container.appendChild(toast);

  setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateX(40px)'; }, 3000);
  setTimeout(() => toast.remove(), 3400);
}

// ══════════════════════════════════════
//  AJAX GENÉRICO
// ══════════════════════════════════════
async function ajaxPost(url, formData) {
  try {
    const res  = await fetch(url, { method: 'POST', body: formData });
    const data = await res.json();
    return data;
  } catch (e) {
    return { sucesso: false, mensagem: 'Erro de comunicação com o servidor.' };
  }
}

async function ajaxGet(url) {
  try {
    const res  = await fetch(url);
    return await res.json();
  } catch (e) {
    return null;
  }
}

// ══════════════════════════════════════
//  CAIXA — BUSCA DE VENDEDOR
// ══════════════════════════════════════
const searchInput = document.getElementById('caixa-search');
const suggestions = document.getElementById('search-suggestions');
let searchTimer   = null;

searchInput?.addEventListener('input', (e) => {
  clearTimeout(searchTimer);
  const q = e.target.value.trim();
  if (q.length < 2) {
    if (suggestions) suggestions.style.display = 'none';
    return;
  }
  searchTimer = setTimeout(() => buscarVendedor(q), 280);
});

async function buscarVendedor(q) {
  const data = await ajaxGet(`${BASE_URL}/api/vendedor/buscar?q=${encodeURIComponent(q)}`);
  if (!data || !Array.isArray(data)) return;

  if (!suggestions) return;

  if (data.length === 0) {
    suggestions.innerHTML = '<div class="px-3 py-2" style="font-size:13px;color:var(--text-muted);">Nenhum resultado.</div>';
    suggestions.style.display = 'block';
    return;
  }

  suggestions.innerHTML = data.map(v => `
    <div class="suggestion-item d-flex align-items-center gap-2 px-3 py-2"
         data-id="${v.id}" style="cursor:pointer;">
      <div class="vendor-thumb initials" style="width:34px;height:34px;font-size:12px;">
        ${v.nome.substring(0,2).toUpperCase()}
      </div>
      <div>
        <div style="font-size:13px;font-weight:600;">${v.nome}</div>
        <div style="font-size:11px;color:var(--text-muted);">
          Bancada ${v.bancada} · ${v.categoria ?? '—'}
          ${v.divida_total > 0
            ? `<span style="color:var(--danger);margin-left:8px;">Dívida: ${formatKz(v.divida_total)}</span>`
            : ''}
        </div>
      </div>
    </div>
  `).join('');

  suggestions.querySelectorAll('.suggestion-item').forEach(item => {
    item.addEventListener('mouseenter', () => item.style.background = 'var(--primary-lt)');
    item.addEventListener('mouseleave', () => item.style.background = '');
    item.addEventListener('click', () => {
      const v = data.find(x => x.id == item.dataset.id);
      if (v) selecionarVendedor(v);
    });
  });

  suggestions.style.display = 'block';
}

function selecionarVendedor(v) {
  if (suggestions) suggestions.style.display = 'none';
  if (searchInput) searchInput.value = v.nome;

  document.getElementById('campo-vendedor-id').value = v.id;
  document.getElementById('cv-nome').textContent    = v.nome;
  document.getElementById('cv-bancada').textContent = 'Bancada ' + v.bancada;
  document.getElementById('cv-divida').textContent  = formatKz(v.divida_total);

  const badge = document.getElementById('cv-badge');
  if (badge) {
    const estadoMap = {
      regular:  { cls: 'badge-regular',  txt: '🟢 Regular' },
      atrasado: { cls: 'badge-atrasado', txt: '🟡 Atrasado' },
      critico:  { cls: 'badge-critico',  txt: '🔴 Crítico' },
    };
    const e = estadoMap[v.estado] || estadoMap.regular;
    badge.innerHTML = `<span class="badge-status ${e.cls}">${e.txt}</span>`;
  }

  document.getElementById('caixa-empty')?.style.setProperty('display','none');
  document.getElementById('receipt-container')?.style.setProperty('display','none');
  document.getElementById('caixa-vendor-card')?.style.setProperty('display','block');

  showToast(`Vendedor identificado: ${v.nome}`, 'success');
}

// ══════════════════════════════════════
//  CAIXA — REGISTAR PAGAMENTO
// ══════════════════════════════════════
document.getElementById('form-pagamento')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = e.target.querySelector('[type="submit"]');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> A processar…';

  const fd  = new FormData(e.target);
  const res = await ajaxPost(`${BASE_URL}/caixa/registar`, fd);

  btn.disabled = false;
  btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Registar Pagamento';

  if (res.sucesso) {
    showToast(res.mensagem, 'success');
    renderFatura(res.dados);
  } else {
    showToast(res.mensagem, 'error');
  }
});

function renderFatura(dados) {
  if (!dados) return;
  document.getElementById('r-nome').textContent    = dados.vendedor   ?? '—';
  document.getElementById('r-bancada').textContent = dados.bancada    ?? '—';
  document.getElementById('r-tipo').textContent    = dados.tipo       ?? '—';
  document.getElementById('r-valor').textContent   = formatKz(dados.valor);
  document.getElementById('r-codigo').textContent  = dados.referencia ?? '—';
  document.getElementById('receipt-date').textContent = dados.data_hora ?? '—';

  const qrDiv = document.getElementById('receipt-qr');
  if (qrDiv && dados.referencia) {
    qrDiv.innerHTML = '';
    const canvas = document.createElement('canvas');
    QRCode.toCanvas(canvas, dados.referencia, { width: 80, margin: 1 }, (err) => {
      if (!err) qrDiv.appendChild(canvas);
    });
  }

  document.getElementById('caixa-vendor-card')?.style.setProperty('display','none');
  document.getElementById('receipt-container')?.style.setProperty('display','block');
}

// ══════════════════════════════════════
//  MODAIS
// ══════════════════════════════════════
function openModal(id) {
  document.getElementById(id)?.classList.add('open');
}
function closeModal(id) {
  document.getElementById(id)?.classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => {
    if (e.target === m) m.classList.remove('open');
  });
});

// Fechar com ESC
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.open').forEach(m =>
      m.classList.remove('open')
    );
  }
});

// ══════════════════════════════════════
//  FORMULÁRIOS AJAX GENÉRICOS
// ══════════════════════════════════════
document.querySelectorAll('[data-ajax-form]').forEach(form => {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = form.querySelector('[type="submit"]');
    const originalHTML = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

    const res = await ajaxPost(form.action, new FormData(form));

    btn.disabled = false;
    btn.innerHTML = originalHTML;

    if (res.sucesso) {
      showToast(res.mensagem, 'success');
      const redirect = form.dataset.redirect;
      if (redirect) setTimeout(() => window.location.href = redirect, 800);
      const modal = form.closest('.modal-overlay');
      if (modal) setTimeout(() => modal.classList.remove('open'), 600);
    } else {
      showToast(res.mensagem || 'Erro. Tente novamente.', 'error');
    }
  });
});

// ══════════════════════════════════════
//  CONFIRMAÇÃO DE EXCLUSÃO
// ══════════════════════════════════════
document.querySelectorAll('[data-confirm]').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm(btn.dataset.confirm || 'Tem a certeza?')) {
      e.preventDefault();
      e.stopPropagation();
    }
  });
});

// ══════════════════════════════════════
//  FILTROS DE TABELA (FRONTEND)
// ══════════════════════════════════════
document.querySelectorAll('[data-filter-tab]').forEach(tab => {
  tab.addEventListener('click', () => {
    const group = tab.dataset.filterTab;
    document.querySelectorAll(`[data-filter-tab="${group}"]`).forEach(t =>
      t.classList.remove('active')
    );
    tab.classList.add('active');
  });
});

// ══════════════════════════════════════
//  WEBCAM (CADASTRO)
// ══════════════════════════════════════
let cameraStream = null;

async function iniciarCamera() {
  try {
    cameraStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
    const video = document.getElementById('webcam-video');
    if (video) {
      video.srcObject = cameraStream;
      video.style.display = 'block';
    }
    document.getElementById('btn-iniciar-cam')?.style.setProperty('display','none');
    document.getElementById('btn-capturar')?.style.setProperty('display','inline-flex');
    showToast('Câmara activada!', 'success');
  } catch (err) {
    showToast('Câmara não disponível. Faça upload da foto.', 'warning');
  }
}

function capturarFoto() {
  const video   = document.getElementById('webcam-video');
  const canvas  = document.getElementById('webcam-canvas');
  const preview = document.getElementById('photo-preview');
  const input   = document.getElementById('foto-data');

  if (!video || !canvas) return;
  canvas.width  = video.videoWidth  || 320;
  canvas.height = video.videoHeight || 240;
  canvas.getContext('2d').drawImage(video, 0, 0);

  const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
  if (preview) { preview.src = dataUrl; preview.style.display = 'block'; }
  if (input)   input.value = dataUrl;

  video.style.display = 'none';
  document.getElementById('btn-capturar')?.style.setProperty('display','none');
  document.getElementById('btn-repetir')?.style.setProperty('display','inline-flex');
  showToast('Foto capturada!', 'success');
}

function repetirFoto() {
  const video   = document.getElementById('webcam-video');
  const preview = document.getElementById('photo-preview');
  if (video)   video.style.display   = 'block';
  if (preview) preview.style.display = 'none';
  document.getElementById('btn-capturar')?.style.setProperty('display','inline-flex');
  document.getElementById('btn-repetir')?.style.setProperty('display','none');
}

// ══════════════════════════════════════
//  UTILIDADES
// ══════════════════════════════════════
function formatKz(valor) {
  return new Intl.NumberFormat('pt-AO', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(valor) + ' Kz';
}

// Auto-dismiss de alertas Bootstrap
setTimeout(() => {
  document.querySelectorAll('.alert').forEach(a => {
    bootstrap.Alert.getOrCreateInstance(a)?.close();
  });
}, 5000);
