<?php
include "./autoload.php";
$titulo = "Consultar Inscrição";
include "./head2.php";

$mensagem = '';
$inscricao = null;

// Verificar se foi passado um código via GET (redirecionamento após inscrição)
if(isset($_GET['codigo'])) {
    $inscricao = utils::buscaInscricaoPorCodigo($_GET['codigo']);
    
    if(!$inscricao) {
        $mensagem = '<div class="alert alert-danger">Inscrição não encontrada</div>';
    }
}
// Verificar se foi enviado um código via POST (formulário de consulta)
elseif(isset($_POST['codigo'])) {
    $inscricao = utils::buscaInscricaoPorCodigo($_POST['codigo']);
    
    if(!$inscricao) {
        $mensagem = '<div class="alert alert-danger">Inscrição não encontrada</div>';
    }
}

// Verificar se há mensagem de sucesso ou erro após upload do comprovativo
if(isset($_GET['success'])) {
    $mensagem = '<div class="alert alert-success">Comprovativo enviado com sucesso! Aguarde a confirmação do pagamento.</div>';
} elseif(isset($_GET['error'])) {
    $mensagem = '<div class="alert alert-danger">Erro ao enviar o comprovativo. Por favor, tente novamente.</div>';
}
?>

<div class="page-content bg-white">
    <div class="section-area section-sp1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Consultar Inscrição</h4>
                        </div>
                        <div class="card-body">
                            <?php if(!$inscricao): ?>
                                <form method="post" class="form">
                                    <div class="form-group">
                                        <label>Código de Inscrição</label>
                                        <input type="text" name="codigo" class="form-control" required>
                                    </div>
                                    <button type="submit" class="btn">Consultar</button>
                                </form>
                                <?php echo $mensagem; ?>
                            <?php else: ?>
                                <!-- Mostrar detalhes da inscrição -->
                                <div class="inscricao-detalhes">
                                    <?php echo $mensagem; ?>
                                    <div class="card mb-4">
                                        <div class="card-header bg-primary text-white">
                                            <h5 class="mb-0">Detalhes da Inscrição</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Código:</strong> <?php echo $inscricao['codigo_inscricao']; ?></p>
                                                    <p><strong>Candidato:</strong> <?php echo $inscricao['candidato_nome']; ?></p>
                                                    <p><strong>Curso:</strong> <?php echo $inscricao['curso_nome']; ?></p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Status:</strong> 
                                                        <?php 
                                                        $estado = (int)$inscricao['estado'];
                                                        $badge_class = '';
                                                        $status_text = '';
                                                        
                                                        switch($estado) {
                                                            case 0:
                                                                $badge_class = 'badge-secondary';
                                                                $status_text = 'Pendente de Aprovação';
                                                                break;
                                                            case 1:
                                                                $badge_class = 'badge-info';
                                                                $status_text = 'Aprovada - Aguardando Pagamento';
                                                                break;
                                                            case 2:
                                                                $badge_class = 'badge-danger';
                                                                $status_text = 'Rejeitada';
                                                                break;
                                                            case 3:
                                                                $badge_class = 'badge-warning';
                                                                $status_text = 'Pagamento em Análise';
                                                                break;
                                                            case 4:
                                                                $badge_class = 'badge-danger';
                                                                $status_text = 'Pagamento Rejeitado';
                                                                break;
                                                            case 5:
                                                                $badge_class = 'badge-success';
                                                                $status_text = 'Matriculado';
                                                                break;
                                                            default:
                                                                $badge_class = 'badge-secondary';
                                                                $status_text = 'Desconhecido';
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $badge_class; ?>">
                                                            <?php echo $status_text; ?>
                                                        </span>
                                                    </p>
                                                    <?php if(!empty($inscricao['data_pagamento'])): ?>
                                                    <p><strong>Data de Pagamento:</strong> <?php echo date('d/m/Y H:i', strtotime($inscricao['data_pagamento'])); ?></p>
                                                    <?php endif; ?>
                                                    <?php if(!empty($inscricao['comprovativo_pagamento'])): ?>
                                                    <p><strong>Comprovativo:</strong> <a href="<?php echo $inscricao['comprovativo_pagamento']; ?>" target="_blank">Visualizar</a></p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php if($inscricao['estado'] == 1 && empty($inscricao['comprovativo_pagamento'])): // Mostrar formulário apenas se a inscrição estiver aprovada e sem comprovativo ?>
                                        <div class="card">
                                            <div class="card-header bg-info text-white">
                                                <h5 class="mb-0">Enviar Comprovativo de Pagamento</h5>
                                            </div>
                                            <div class="card-body">
                                                <form action="acoes/upload_comprovativo.php" method="post" enctype="multipart/form-data">
                                                    <input type="hidden" name="codigo_inscricao" value="<?php echo $inscricao['codigo_inscricao']; ?>">
                                                    <div class="form-group">
                                                        <label>Anexar Comprovativo de Pagamento</label>
                                                        <input type="file" name="comprovativo" class="form-control" required accept="image/*,application/pdf">
                                                        <small class="form-text text-muted">Formatos aceitos: imagens e PDF. Tamanho máximo: 5MB</small>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Enviar Comprovativo</button>
                                                </form>
                                            </div>
                                        </div>
                                    <?php elseif($inscricao['estado'] == 1 && !empty($inscricao['comprovativo_pagamento']) && empty($inscricao['data_pagamento'])): // Comprovativo enviado, aguardando análise ?>
                                        <div class="alert alert-warning">
                                            <i class="fa fa-clock-o"></i> Seu comprovativo de pagamento foi enviado e está em análise. Aguarde a confirmação.
                                        </div>
                                    <?php elseif($inscricao['estado'] == 1 && !empty($inscricao['data_pagamento'])): // Pagamento confirmado ?>
                                        <div class="alert alert-success">
                                            <i class="fa fa-check-circle"></i> Seu pagamento foi confirmado! Agora você pode completar as informações adicionais para finalizar sua matrícula.
                                        </div>
                                        
                                        <div class="card mt-4">
                                            <div class="card-header bg-success text-white">
                                                <h5 class="mb-0">Completar Matrícula</h5>
                                            </div>
                                            <div class="card-body">
                                                <p>Para finalizar sua matrícula, é necessário preencher informações adicionais importantes para seu cadastro acadêmico.</p>
                                                <p>Clique no botão abaixo para continuar o processo:</p>
                                                <a href="matricula.php?codigo=<?php echo $inscricao['codigo_inscricao']; ?>" class="btn btn-success btn-lg mt-2">
                                                    <i class="fa fa-check-circle"></i> Completar Informações da Matrícula
                                                </a>
                                            </div>
                                        </div>
                                    <?php elseif($inscricao['estado'] == 4): // Pagamento rejeitado ?>
                                        <div class="alert alert-danger">
                                            <i class="fa fa-exclamation-circle"></i> Seu comprovativo foi rejeitado. Por favor, entre em contato com a instituição para mais informações.
                                        </div>
                                    <?php elseif($inscricao['estado'] == 5): // Matriculado ?>
                                        <div class="alert alert-success">
                                            <i class="fa fa-check-circle"></i> Parabéns! Sua matrícula foi concluída com sucesso.
                                        </div>
                                    <?php elseif($inscricao['estado'] == 0): // Pendente de aprovação ?>
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle"></i> Sua inscrição está em análise. Aguarde a aprovação para prosseguir com o pagamento.
                                        </div>
                                    <?php elseif($inscricao['estado'] == 2): // Rejeitada ?>
                                        <div class="alert alert-danger">
                                            <i class="fa fa-times-circle"></i> Sua inscrição foi rejeitada. Por favor, entre em contato com a instituição para mais informações.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "./footer.php"; ?>
