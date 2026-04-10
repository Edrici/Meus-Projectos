<?php // views/usuarios/lista.php ?>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
  <div>
    <div class="section-title">Gestão de Usuários</div>
    <div class="section-sub">Administradores e operadores do sistema</div>
  </div>
  <button class="btn-primary-mmk" onclick="openModal('modal-novo-usuario')">
    <i class="bi bi-person-plus"></i> Novo Usuário
  </button>
</div>

<!-- KPIs -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="kpi-card">
      <div class="kpi-icon blue"><i class="bi bi-shield-fill"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= (int)($kpis['admins'] ?? 0) ?></div>
        <div class="kpi-label">Administradores</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="kpi-card">
      <div class="kpi-icon green"><i class="bi bi-person-badge-fill"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= (int)($kpis['operadores'] ?? 0) ?></div>
        <div class="kpi-label">Operadores</div>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="kpi-card">
      <div class="kpi-icon green"><i class="bi bi-person-check-fill"></i></div>
      <div class="kpi-info">
        <div class="kpi-value"><?= (int)($kpis['ativos'] ?? 0) ?></div>
        <div class="kpi-label">Activos</div>
      </div>
    </div>
  </div>
</div>

<!-- Tabela -->
<div class="card-mmk">
  <div class="overflow-table">
    <table class="table-mmk">
      <thead>
        <tr>
          <th>Usuário</th>
          <th>Email</th>
          <th>Perfil</th>
          <th>Último Acesso</th>
          <th>Estado</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($usuarios as $u):
          $ini = strtoupper(substr($u['nome'], 0, 2));
          $self = $u['id'] === (int)sessaoUsuario()['id'];
        ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="user-avatar" style="width:34px;height:34px;font-size:12.5px;background:<?= $u['perfil']==='admin' ? '#1A6BD8' : 'var(--primary)' ?>;">
                <?= htmlspecialchars($ini) ?>
              </div>
              <div>
                <strong><?= htmlspecialchars($u['nome']) ?></strong>
                <?php if ($self): ?>
                <span style="font-size:11px;color:var(--text-muted);"> (você)</span>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td style="color:var(--text-muted);"><?= htmlspecialchars($u['email']) ?></td>
          <td>
            <span class="role-chip <?= $u['perfil']==='admin' ? 'role-admin' : 'role-operator' ?>">
              <?= $u['perfil'] === 'admin' ? 'Admin' : 'Operador' ?>
            </span>
          </td>
          <td style="color:var(--text-muted);">
            <?= $u['ultimo_acesso'] ? formatarDataHora($u['ultimo_acesso']) : '—' ?>
          </td>
          <td>
            <?php if ($u['ativo']): ?>
            <span style="display:inline-flex;align-items:center;gap:5px;font-size:12.5px;color:var(--success);font-weight:600;">
              <span style="width:7px;height:7px;background:var(--success);border-radius:50%;display:inline-block;"></span>Activo
            </span>
            <?php else: ?>
            <span style="display:inline-flex;align-items:center;gap:5px;font-size:12.5px;color:var(--text-muted);font-weight:600;">
              <span style="width:7px;height:7px;background:var(--border);border-radius:50%;display:inline-block;"></span>Inactivo
            </span>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex gap-1">
              <button class="btn-icon" title="Editar"
                      onclick="abrirEditar(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['nome'])) ?>', '<?= htmlspecialchars($u['email']) ?>', '<?= $u['perfil'] ?>')">
                <i class="bi bi-pencil"></i>
              </button>
              <?php if (!$self): ?>
              <button class="btn-icon" title="<?= $u['ativo'] ? 'Desactivar' : 'Activar' ?>"
                      onclick="toggleAtivo(<?= $u['id'] ?>)">
                <i class="bi bi-<?= $u['ativo'] ? 'toggle-on' : 'toggle-off' ?>"></i>
              </button>
              <button class="btn-icon danger" title="Eliminar"
                      onclick="eliminarUsuario(<?= $u['id'] ?>)">
                <i class="bi bi-trash"></i>
              </button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal: Novo Usuário -->
<div class="modal-overlay" id="modal-novo-usuario">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title">Novo Usuário</div>
      <button class="modal-close" onclick="closeModal('modal-novo-usuario')">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <form action="<?= BASE_URL ?>/usuarios/novo"
          method="POST" data-ajax-form data-redirect="<?= BASE_URL ?>/usuarios">
      <?= csrfInput() ?>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label-mmk">Nome completo *</label>
            <input type="text" name="nome" class="form-control-mmk" placeholder="Nome do usuário" required>
          </div>
          <div class="col-12">
            <label class="form-label-mmk">Email *</label>
            <input type="email" name="email" class="form-control-mmk" placeholder="email@mercadomk.ao" required>
          </div>
          <div class="col-12">
            <label class="form-label-mmk">Perfil *</label>
            <select name="perfil" class="form-control-mmk">
              <option value="operador">Operador</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label-mmk">Senha *</label>
            <input type="password" name="senha" class="form-control-mmk"
                   placeholder="••••••••" minlength="8" required>
          </div>
          <div class="col-6">
            <label class="form-label-mmk">Confirmar *</label>
            <input type="password" name="confirmar" class="form-control-mmk"
                   placeholder="••••••••" required>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary-mmk"
                onclick="closeModal('modal-novo-usuario')">Cancelar</button>
        <button type="submit" class="btn-primary-mmk">
          <i class="bi bi-person-check"></i> Criar Usuário
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Editar Usuário -->
<div class="modal-overlay" id="modal-editar-usuario">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title">Editar Usuário</div>
      <button class="modal-close" onclick="closeModal('modal-editar-usuario')">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <form id="form-editar-usuario" method="POST" data-ajax-form
          data-redirect="<?= BASE_URL ?>/usuarios">
      <?= csrfInput() ?>
      <div class="modal-body">
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label-mmk">Nome *</label>
            <input type="text" name="nome" id="edit-nome" class="form-control-mmk" required>
          </div>
          <div class="col-12">
            <label class="form-label-mmk">Email *</label>
            <input type="email" name="email" id="edit-email" class="form-control-mmk" required>
          </div>
          <div class="col-12">
            <label class="form-label-mmk">Perfil</label>
            <select name="perfil" id="edit-perfil" class="form-control-mmk">
              <option value="operador">Operador</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label-mmk">Nova senha (deixe vazio para manter)</label>
            <input type="password" name="nova_senha" class="form-control-mmk"
                   placeholder="••••••••" minlength="8">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary-mmk"
                onclick="closeModal('modal-editar-usuario')">Cancelar</button>
        <button type="submit" class="btn-primary-mmk">
          <i class="bi bi-check-lg"></i> Guardar
        </button>
      </div>
    </form>
  </div>
</div>

<script>
const csrfToken = '<?= gerarCsrfToken() ?>';

function abrirEditar(id, nome, email, perfil) {
  document.getElementById('edit-nome').value   = nome;
  document.getElementById('edit-email').value  = email;
  document.getElementById('edit-perfil').value = perfil;
  document.getElementById('form-editar-usuario').action =
    `<?= BASE_URL ?>/usuarios/${id}/editar`;
  openModal('modal-editar-usuario');
}

async function toggleAtivo(id) {
  const fd = new FormData();
  fd.append('<?= CSRF_TOKEN_NAME ?>', csrfToken);
  const res = await ajaxPost(`<?= BASE_URL ?>/usuarios/${id}/toggle`, fd);
  showToast(res.mensagem, res.sucesso ? 'success' : 'error');
  if (res.sucesso) setTimeout(() => location.reload(), 700);
}

async function eliminarUsuario(id) {
  if (!confirm('Eliminar este usuário? Esta acção não pode ser desfeita.')) return;
  const fd = new FormData();
  fd.append('<?= CSRF_TOKEN_NAME ?>', csrfToken);
  const res = await ajaxPost(`<?= BASE_URL ?>/usuarios/${id}/eliminar`, fd);
  showToast(res.mensagem, res.sucesso ? 'success' : 'error');
  if (res.sucesso) setTimeout(() => location.reload(), 700);
}
</script>
