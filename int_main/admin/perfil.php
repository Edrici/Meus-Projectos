<?php
include "../autoload.php";
require_once 'auth.php';
require_once __DIR__ . '/../classes/utils.php';

if (!verificaAutenticacao()) {
    header("Location: ./login.php");
    exit();
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin = utils::buscaUsuarioLogado();

if ($admin) {
    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['user_id'] = (int) $admin['id']; // usado pelo endpoint de upload
}

include "head.php";

$conn = buscaConexao();
$rawFoto = '';
if (!empty($_SESSION['admin_id'])) {
    $stmt = $conn->prepare("SELECT foto FROM perfil WHERE usuario_id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $rawFoto = $row['foto'] ?? '';
    }
    if (isset($stmt)) $stmt->close();
}

// fallback: caminho relativo dentro da pasta admin
$fotoUrl = './uploads/perfil/';
if (!empty($rawFoto)) {
    if (stripos($rawFoto, 'http://') === 0 || stripos($rawFoto, 'https://') === 0) {
        $fotoUrl = $rawFoto;
    } elseif (strpos($rawFoto, 'uploads/') === 0) {
        $fotoUrl = '../' . $rawFoto;
    } elseif (strpos($rawFoto, 'admin/uploads/') === 0) {
        $fotoUrl = './' . str_replace('admin/', '', $rawFoto);
    } else {
        $fotoUrl = $rawFoto;
    }
}

$nomeUsuario = htmlspecialchars($admin['usuario'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
?>

<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="row justify-content-center my-5">
            <div class="col-sm-10 col-md-8 col-lg-6">
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="avatar-wrap" aria-hidden="true">
                            <img id="perfilImg" src="<?php echo htmlspecialchars($fotoUrl, ENT_QUOTES, 'UTF-8'); ?>"
                                 alt="Foto de <?php echo $nomeUsuario; ?>">
                        </div>
                        <h2 class="profile-name"><?php echo $nomeUsuario; ?></h2>
                        <p class="profile-sub">Administrador</p>
                    </div>

                    <div class="profile-body">
                        <form id="formFoto" enctype="multipart/form-data" onsubmit="return false;">
                            <label for="fotoInput" class="file-label">
                                <input type="file" id="fotoInput" name="foto" accept="image/*">
                                <span class="file-btn">Selecionar imagem</span>
                                <span class="file-filename" id="fileName">Nenhuma imagem selecionada</span>
                            </label>
                            <div class="actions">
                                <button id="uploadBtn" type="button" class="btn btn-primary">Salvar</button>
                            </div>
                        </form>
                        <div id="msg" role="status" aria-live="polite"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
/* Estilo profissional e limpo para a caixa de perfil */
.profile-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(22, 28, 37, 0.08);
    padding: 28px;
    text-align: center;
    transition: transform .12s ease, box-shadow .12s ease;
    margin: 0 auto;
}
.profile-card:hover { transform: translateY(-4px); box-shadow: 0 20px 45px rgba(22,28,37,0.12); }

.profile-header { padding-bottom: 14px; border-bottom: 1px solid #eef2f6; }
.avatar-wrap {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f7fafc 0%, #ffffff 100%);
    border: 6px solid #f6f8fb;
}
.avatar-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.profile-name {
    margin: 8px 0 0;
    font-size: 1.35rem;
    font-weight: 600;
    color: #162029;
}
.profile-sub {
    margin: 0;
    color: #6b7280;
    font-size: 0.95rem;
}

/* Form */
.file-label {
    display:flex;
    align-items:center;
    gap:12px;
    justify-content:center;
    margin-top:18px;
    flex-wrap:wrap;
}
.file-label input[type="file"]{ display:none; }
.file-btn {
    background: linear-gradient(90deg,#0d6efd,#3b82f6);
    color: #fff;
    padding: 8px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-weight:600;
    box-shadow: 0 6px 18px rgba(13,110,253,0.12);
}
.file-btn:hover { filter:brightness(0.98); }

.file-filename {
    font-size:0.95rem;
    color:#4b5563;
}

/* Actions */
.actions {
    display:flex;
    gap:10px;
    justify-content:center;
    margin-top:16px;
}
.btn {
    padding: 8px 14px;
    border-radius: 8px;
    font-weight:600;
    border: 1px solid transparent;
}
.btn-light {
    background: #f8fafc;
    color: #213547;
    border-color: #e6eef6;
}

/* Mensagens */
#msg .alert { margin-top: 14px; border-radius:8px; padding:10px 12px; font-size:0.95rem; }
@media (max-width:576px){
    .avatar-wrap{ width:140px;height:140px; }
}
</style>

<script>
(function(){
    const fotoInput = document.getElementById('fotoInput');
    const perfilImg = document.getElementById('perfilImg');
    const uploadBtn = document.getElementById('uploadBtn');
    const msg = document.getElementById('msg');
    const fileName = document.getElementById('fileName');

    fotoInput.addEventListener('change', function(){
        const f = this.files[0];
        if (!f) {
            fileName.textContent = 'Nenhuma imagem selecionada';
            return;
        }
        fileName.textContent = f.name;
        const url = URL.createObjectURL(f);
        perfilImg.src = url;
    });

    uploadBtn.addEventListener('click', function(){
        const file = fotoInput.files[0];
        if (!file) {
            msg.innerHTML = '<div class="alert alert-warning">Selecione uma imagem antes de enviar.</div>';
            return;
        }

        // validação simples no cliente: tamanho máximo 2MB
        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
            msg.innerHTML = '<div class="alert alert-danger">A imagem deve ter no máximo 2MB.</div>';
            return;
        }

        const fd = new FormData();
        fd.append('foto', file);

        uploadBtn.disabled = true;
        uploadBtn.textContent = 'Enviando...';
        msg.innerHTML = '<div class="alert alert-info">Enviando imagem...</div>';

        fetch('./actions/actualizar_foto_perfil.php', {
            method: 'POST',
            body: fd,
            credentials: 'same-origin'
        }).then(r => r.json())
          .then(data => {
              if (data.estado === 'ok') {
                  const nova = (data.foto.indexOf('http') === 0) ? data.foto : ('../' + data.foto);
                  perfilImg.src = nova + '?t=' + Date.now();
                  msg.innerHTML = '<div class="alert alert-success">Foto atualizada com sucesso.</div>';
              } else {
                  msg.innerHTML = '<div class="alert alert-danger">' + (data.texto || 'Erro no upload.') + '</div>';
              }
          }).catch(err => {
              console.error(err);
              msg.innerHTML = '<div class="alert alert-danger">Erro na requisição.</div>';
          }).finally(() => {
              uploadBtn.disabled = false;
              uploadBtn.textContent = 'Alterar foto';
          });
    });
})();
</script>

<?php
include "footer.php";
?>

