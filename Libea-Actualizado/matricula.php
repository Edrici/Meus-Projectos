<?php
include "./autoload.php";
$titulo = "Matrícula";
include "./head3.php";

// Verificar se o código de inscrição foi informado
if(!isset($_GET['codigo'])) {
    header("Location: ./");
    exit;
}

$codigo = htmlspecialchars($_GET['codigo']);
$inscricao = BuscaInscricao::porCodigo($codigo);

// Verificar se a inscrição existe e se o pagamento já foi confirmado
if(!$inscricao || $inscricao['estado'] != 1 || empty($inscricao['data_pagamento'])) {
    // Redirecionar para página de erro ou consulta
    header("Location: ./consultar-inscricao.php?erro=nao_autorizado");
    exit;
}

// Buscar dados do candidato
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT * FROM candidato WHERE id = ?");
$stmt->bind_param("i", $inscricao['candidato_id']);
$stmt->execute();
$candidato = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Buscar dados do curso
$stmt = $conn->prepare("SELECT * FROM curso WHERE id = ?");
$stmt->bind_param("i", $candidato['curso_id']);
$stmt->execute();
$curso = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<link rel="stylesheet" href="assets/css/inscricao.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Content -->
<div class="page-content bg-white">
    <!-- inner page banner -->
    <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
        <div class="container">
            <div class="page-banner-entry">
                <h1 class="text-white">Formulário de Matrícula</h1>
            </div>
        </div>
    </div>
    <!-- Breadcrumb row -->
    <div class="breadcrumb-row">
        <div class="container">
            <ul class="list-inline">
                <li><a href="./">Início</a></li>
                <li>Matrícula</li>
            </ul>
        </div>
    </div>
    <!-- Breadcrumb row END -->

    <div class="content-block">
        <div class="section-area section-sp1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="alert alert-info">
                            <h4 class="alert-heading"><i class="fa fa-info-circle"></i> Informações da Matrícula</h4>
                            <p>Caro(a) <strong><?php echo htmlspecialchars($candidato['nome']); ?></strong>, sua inscrição para o curso <strong><?php echo htmlspecialchars($curso['nome']); ?></strong> foi aprovada e seu pagamento foi confirmado.</p>
                            <p>Complete os dados adicionais abaixo para finalizar sua matrícula. Estes dados são importantes para seu cadastro acadêmico completo.</p>
                            <hr>
                            <p class="mb-0"><strong>Código de Inscrição:</strong> <?php echo htmlspecialchars($codigo); ?></p>
                        </div>

                        <form onsubmit="finalizarMatricula(this, event)" method="post" action="acoes/finalizar_matricula.php">
                            <!-- Dados adicionais do aluno -->
                            <div class="heading-bx left mb-4 mt-5">
                                <h2 class="title-head">Dados Adicionais</h2>
                            </div>
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Trabalha? *</label>
                                        <select name="trabalha" class="form-control" required>
                                            <option value="">Selecione</option>
                                            <option value="1">Sim</option>
                                            <option value="0">Não</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Tipo de Trabalho</label>
                                        <select name="tipo_trabalho" class="form-control">
                                            <option value="">Selecione</option>
                                            <option value="proprio">Conta Própria</option>
                                            <option value="outrem">Conta de Outrem</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="form-group">
                                        <label>Ocupação</label>
                                        <input name="ocupacao" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Situação de Serviço Militar</label>
                                        <input name="situacao_militar" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Tem irmãos na mesma escola? *</label>
                                        <select name="tem_irmaos" class="form-control" required>
                                            <option value="">Selecione</option>
                                            <option value="1">Sim</option>
                                            <option value="0">Não</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Sofre de problemas médicos? *</label>
                                        <select name="problemas_medicos" class="form-control" required>
                                            <option value="">Selecione</option>
                                            <option value="1">Sim</option>
                                            <option value="0">Não</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Está apto para aulas de Ed. Física? *</label>
                                        <select name="apto_ed_fisica" class="form-control" required>
                                            <option value="">Selecione</option>
                                            <option value="1">Sim</option>
                                            <option value="0">Não</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Nome do Pai</label>
                                        <input name="nome_pai" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Nome da Mãe</label>
                                        <input name="nome_mae" type="text" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <!-- Encarregado de Educação -->
                            <div class="heading-bx left mb-4 mt-5">
                                <h2 class="title-head">Encarregado de Educação</h2>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Nome Completo *</label>
                                        <input name="enc_nome" type="text" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Parentesco com o aluno *</label>
                                        <input name="enc_parentesco" type="text" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Morada *</label>
                                        <textarea name="enc_morada" class="form-control" required></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Telemóvel *</label>
                                        <input name="enc_telemovel" type="tel" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input name="enc_email" type="email" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Empresa</label>
                                        <input name="enc_empresa" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Ocupação *</label>
                                        <input name="enc_ocupacao" type="text" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Observações</label>
                                        <textarea name="observacoes" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="codigo_inscricao" value="<?php echo htmlspecialchars($codigo); ?>">
                            <input type="hidden" name="candidato_id" value="<?php echo htmlspecialchars($inscricao['candidato_id']); ?>">

                            <div class="col-lg-12 mt-4">
                                <button type="submit" class="btn button-md">Finalizar Matrícula</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function finalizarMatricula(form, event) {
    event.preventDefault();
    
    // Validar campos obrigatórios
    const camposRequeridos = [
        { campo: 'trabalha', mensagem: 'Por favor, informe se você trabalha.' },
        { campo: 'tem_irmaos', mensagem: 'Por favor, informe se você tem irmãos na mesma escola.' },
        { campo: 'problemas_medicos', mensagem: 'Por favor, informe se você sofre de problemas médicos.' },
        { campo: 'apto_ed_fisica', mensagem: 'Por favor, informe se você está apto para aulas de educação física.' },
        { campo: 'enc_nome', mensagem: 'Por favor, informe o nome do encarregado de educação.' },
        { campo: 'enc_parentesco', mensagem: 'Por favor, informe o parentesco do encarregado.' },
        { campo: 'enc_morada', mensagem: 'Por favor, informe a morada do encarregado.' },
        { campo: 'enc_telemovel', mensagem: 'Por favor, informe o telemóvel do encarregado.' },
        { campo: 'enc_ocupacao', mensagem: 'Por favor, informe a ocupação do encarregado.' }
    ];
    
    for (const item of camposRequeridos) {
        const campo = form.elements[item.campo];
        if (!campo || !campo.value.trim()) {
            Swal.fire('Atenção', item.mensagem, 'warning');
            return;
        }
    }
    
    // Mostrar indicador de carregamento
    Swal.fire({
        title: 'A processar...',
        text: 'Finalizando sua matrícula',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Enviar formulário via AJAX
    let formData = new FormData(form);
    
    $.ajax({
        type: "POST",
        url: form.getAttribute('action'),
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(data) {
            if (data.estado === "ok") {
                Swal.fire({
                    title: 'Matrícula Finalizada!',
                    text: 'Sua matrícula foi concluída com sucesso! Em breve você receberá informações sobre sua turma.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'confirmacao-matricula.php?codigo=' + data.codigo;
                });
            } else {
                Swal.fire('Erro', data.texto || 'Ocorreu um erro ao finalizar sua matrícula.', 'error');
            }
        },
        error: function() {
            Swal.fire('Erro', 'Ocorreu um erro de conexão. Por favor, tente novamente.', 'error');
        }
    });
}
</script>

<?php include "./footer.php"; ?>
