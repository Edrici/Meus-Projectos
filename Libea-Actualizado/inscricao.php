<?php
include "./autoload.php";
$titulo = "Inscrição";
include "./head3.php";
?>
<link rel="stylesheet" href="assets/css/inscricao.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
$buscaCursos = utils::buscaCursos(1,"",10000);
?>

<!-- Content -->
<div class="page-content bg-white">
    <!-- inner page banner -->
    <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
        <div class="container">
            <div class="page-banner-entry">
                <h1 class="text-white">Formulário de Inscrição</h1>
            </div>
        </div>
    </div>
    <!-- Breadcrumb row -->
    <div class="breadcrumb-row">
        <div class="container">
            <ul class="list-inline">
                <li><a href="./">Início</a></li>
                <li>Inscrição</li>
            </ul>
        </div>
    </div>
    <!-- Breadcrumb row END -->
    <!-- inner page banner END -->
    <div class="content-block">
        <!-- About Us -->
        <div class="section-area section-sp1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <form onsubmit="validarInscricao(this, event)" method="post" action="acoes/adicionar_inscricao.php" enctype="multipart/form-data">
                            <!-- 1. Dados do Aluno -->
                            <div class="heading-bx left mb-4">
                                <h2 class="title-head">Dados do Candidato</h2>
                                <p class="mb-0">Preencha seus dados pessoais básicos e escolha o curso desejado. Após aprovação, você será convidado a completar seus dados para matrícula.</p>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Nome Completo *</label>
                                        <input name="nome" type="text" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Sexo *</label>
                                        <select name="sexo" class="form-control" required>
                                            <option value="">Selecione</option>
                                            <option value="M">Masculino</option>
                                            <option value="F">Feminino</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Data de Nascimento *</label>
                                        <input name="data_nascimento" type="date" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Nacionalidade *</label>
                                        <input name="nacionalidade" type="text" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>BI / Nº do Documento *</label>
                                        <input name="bi" type="text" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Classe a Frequentar *</label>
                                        <select name="classe" class="form-control" required>
                                            <option value="">Selecione</option>
                                            <option value="10">10ª Classe</option>
                                            <option value="11">11ª Classe</option>
                                            <option value="12">12ª Classe</option>
                                            <option value="13">13ª Classe</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Período *</label>
                                        <select name="periodo" class="form-control" required>
                                            <option value="">Selecione</option>
                                            <option value="1">Manhã</option>
                                            <option value="2">Tarde</option>
                                            <option value="3">Noite</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Curso *</label>
                                        <select name="curso_id" class="form-control" required>
                                            <option value="">Selecione um curso</option>
                                            <?php foreach($buscaCursos["data"] as $curso): ?>
                                                <option value="<?php echo $curso['id']; ?>"><?php echo $curso['nome']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Morada *</label>
                                        <textarea name="morada" class="form-control" required></textarea>
                                    </div>
                                </div>

                                <!-- Campos de Upload -->
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Foto do Aluno (JPG/PNG) *</label>
                                        <input name="foto" type="file" required class="form-control" accept="image/jpeg,image/png" onchange="previewFile(this, 'preview-foto')">
                                        <small class="form-text text-muted">Tamanho máximo: 2MB</small>
                                        <div id="preview-foto" class="mt-2 preview-area"></div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Bilhete de Identidade (PDF) *</label>
                                        <input name="bi_pdf" type="file" required class="form-control" accept="application/pdf" onchange="previewPDF(this, 'preview-bi')">
                                        <small class="form-text text-muted">Tamanho máximo: 5MB</small>
                                        <div id="preview-bi" class="mt-2 preview-area"></div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Certificado de Habilitações (PDF) *</label>
                                        <input name="certificado" type="file" required class="form-control" accept="application/pdf" onchange="previewPDF(this, 'preview-cert')">
                                        <small class="form-text text-muted">Tamanho máximo: 5MB</small>
                                        <div id="preview-cert" class="mt-2 preview-area"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Contato principal (telemóvel) *</label>
                                        <input name="telemovel" type="tel" required class="form-control" placeholder="+244 9XX XXX XXX">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Email *</label>
                                        <input name="email" type="email" required class="form-control" placeholder="seu@email.com">
                                        <small class="form-text text-muted">Usaremos este email para enviar informações sobre sua inscrição</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Informações Adicionais -->
                            <div class="row">
                                <div class="col-lg-12 mt-4 mb-4">
                                    <div class="form-group">
                                        <div class="alert alert-info">
                                            <strong>Informação:</strong> Os demais dados serão solicitados na etapa de matrícula, após a aprovação de sua candidatura.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 mt-4">
                                <button type="submit" class="btn button-md">Enviar Inscrição</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validarInscricao(form, event) {
    event.preventDefault();
    
    // Validar campos obrigatórios
    const camposRequeridos = [
        { campo: 'nome', mensagem: 'Por favor, insira seu nome completo.' },
        { campo: 'sexo', mensagem: 'Por favor, selecione seu sexo.' },
        { campo: 'nacionalidade', mensagem: 'Por favor, insira sua nacionalidade.' },
        { campo: 'morada', mensagem: 'Por favor, insira sua morada.' },
        { campo: 'classe', mensagem: 'Por favor, selecione sua classe anterior.' },
        { campo: 'curso_id', mensagem: 'Por favor, selecione um curso.' },
        { campo: 'telemovel', mensagem: 'Por favor, insira seu telemóvel.' },
        { campo: 'email', mensagem: 'Por favor, insira seu email.' }
    ];
    
    for (const item of camposRequeridos) {
        const campo = form.elements[item.campo];
        if (!campo || !campo.value.trim()) {
            Swal.fire('Atenção', item.mensagem, 'warning');
            return;
        }
    }
    
    // Validar email
    const email = form.elements['email'].value;
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        Swal.fire('Atenção', 'Por favor, insira um email válido.', 'warning');
        return;
    }
    
    // Validar arquivos
    const arquivos = ['foto', 'bi_pdf', 'certificado'];
    for (const arquivo of arquivos) {
        const campo = form.elements[arquivo];
        if (!campo || !campo.files || !campo.files[0]) {
            Swal.fire('Atenção', `Por favor, faça upload do arquivo ${arquivo.replace('_pdf', '')} solicitado.`, 'warning');
            return;
        }
    }
    
    // Se todas as validações passarem, envia o formulário
    enviarInscricao(form, event);
}

function enviarInscricao(isto, e) {
    e.preventDefault();
    e.stopPropagation();

    var formData = new FormData(isto);

    $.ajax({
        type: "POST",
        url: isto.getAttribute("action"),
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function (data) {
            if (data["estado"] === "ok") {
                isto.reset(); // Limpa o formulário
                document.getElementById('preview-foto').innerHTML = '';
                document.getElementById('preview-bi').innerHTML = '';
                document.getElementById('preview-cert').innerHTML = '';

                // Usar o código de inscrição retornado diretamente pelo backend
                let codigo = data.codigo_inscricao || null;
                let msg = 'Inscrição realizada com sucesso!';
                if (codigo) {
                    msg += '\nSeu código de inscrição: ' + codigo;
                }
                Swal.fire({
                    title: 'Sucesso!',
                    text: msg,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (codigo) {
                        window.location.href = 'confirmacao.php?codigo=' + codigo;
                    }
                });
            } else {
                Swal.fire('Erro', data["texto"], 'error');
            }
        },
        error: function (xhr) {
            Swal.fire('Erro', 'Ocorreu um erro ao processar a inscrição. Verifique sua conexão.', 'error');
        }
    });
}

function previewFile(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    
    if (file) {
        // Verificar tamanho (2MB para imagens)
        if (file.size > 2 * 1024 * 1024) {
            alert('A imagem deve ter no máximo 2MB');
            input.value = '';
            preview.innerHTML = '';
            return;
        }

        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}

function previewPDF(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    
    if (file) {
        // Verificar tamanho (5MB para PDFs)
        if (file.size > 5 * 1024 * 1024) {
            alert('O PDF deve ter no máximo 5MB');
            input.value = '';
            preview.innerHTML = '';
            return;
        }

        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `
                <a href="${e.target.result}" class="pdf-preview-link" target="_blank">
                    Visualizar PDF
                </a>
            `;
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.innerHTML = '';
    }
}
</script>

<?php include "./footer.php"; ?>
