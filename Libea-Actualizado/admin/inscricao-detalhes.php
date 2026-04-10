<?php
include "../autoload.php";
$titulo = "Detalhes da Inscrição";
include "head.php";

// Verifica se o usuário está logado
if(!utils::estaLogado()){
    header("Location: login.php");
    exit;
}

// Verificar se o código foi fornecido
if(!isset($_GET['codigo'])) {
    header("Location: inscricoes.php");
    exit;
}

$codigo = htmlspecialchars($_GET['codigo'] ?? '');
$inscricao = BuscaInscricao::porCodigo($codigo);

if(!$inscricao) {
    header("Location: inscricoes.php");
    exit;
}

// Buscar dados completos do candidato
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

<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Detalhes da Inscrição</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="index.php"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li><a href="inscricoes.php">Inscrições</a></li>
                <li>Detalhes</li>
            </ul>
        </div>
        
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title d-flex justify-content-between align-items-center">
                        <h4>Inscrição: <?php echo htmlspecialchars($inscricao['codigo_inscricao']); ?></h4>
                        <a href="inscricoes.php" class="btn-secondry"><i class="fa fa-arrow-left"></i> Voltar</a>
                    </div>
                    
                    <div class="widget-inner">
                        <!-- Status atual e ações -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="card-title mb-0"><i class="fa fa-info-circle mr-2"></i>Status da Inscrição</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php 
                                        $inscricaoObj = new Inscricao($inscricao['id']);
                                        ?>
                                        <div class="mt-2">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span><strong>Estado da Inscrição:</strong></span>
                                                <span><?php echo $inscricaoObj->getEstadoBadge(); ?></span>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span><strong>Estado do Pagamento:</strong></span>
                                                <span><?php echo $inscricaoObj->getEstadoPagamentoBadge(); ?></span>
                                            </div>
                                            
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span><strong>Data de Inscrição:</strong></span>
                                                <span><?php echo date('d/m/Y H:i', strtotime($inscricao['data_criacao'])); ?></span>
                                            </div>
                                            
                                            <?php if(!empty($inscricao['data_alteracao'])): ?>
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span><strong>Última Atualização:</strong></span>
                                                <span><?php echo date('d/m/Y H:i', strtotime($inscricao['data_alteracao'])); ?></span>
                                            </div>
                                            <?php endif; ?>
                                            
                                            <?php if(!empty($inscricao['comprovativo_pagamento'])): ?>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span><strong>Comprovativo:</strong></span>
                                                <a href="../<?php echo $inscricao['comprovativo_pagamento']; ?>" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="fa fa-eye"></i> Visualizar
                                                </a>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="card-title mb-0"><i class="fa fa-cogs mr-2"></i>Ações Disponíveis</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Estado 0: Inscrição Pendente -->
                                        <?php if($inscricao['estado'] == 0): ?>
                                            <div class="alert alert-secondary">
                                                <i class="fa fa-info-circle"></i> Esta inscrição está pendente de aprovação.
                                            </div>
                                            <div class="d-flex flex-wrap">
                                                <a href="acoes/aprovar_inscricao.php?codigo=<?php echo $inscricao['codigo_inscricao']; ?>" class="btn btn-success m-1">
                                                    <i class="fa fa-check"></i> Aprovar Inscrição
                                                </a>
                                                <a href="acoes/rejeitar_inscricao.php?codigo=<?php echo $inscricao['codigo_inscricao']; ?>" class="btn btn-danger m-1">
                                                    <i class="fa fa-times"></i> Rejeitar Inscrição
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Estado 1: Inscrição Aprovada -->
                                        <?php if($inscricao['estado'] == 1): ?>
                                            <?php 
                                            // Verificar se tem comprovativo e se tem data_pagamento
                                            $tem_comprovativo = !empty($inscricao['comprovativo_pagamento']);
                                            $pagamento_confirmado = !empty($inscricao['data_pagamento']);
                                            ?>
                                            
                                            <?php if(!$tem_comprovativo): ?>
                                                <!-- Aprovado sem comprovativo -->
                                                <div class="alert alert-info">
                                                    <i class="fa fa-info-circle"></i> Inscrição aprovada. Aguardando envio do comprovativo de pagamento pelo candidato.
                                                </div>
                                            <?php elseif($tem_comprovativo && !$pagamento_confirmado): ?>
                                                <!-- Aprovado com comprovativo, aguardando confirmação do pagamento -->
                                                <div class="alert alert-warning">
                                                    <i class="fa fa-exclamation-triangle"></i> Comprovativo enviado, aguardando análise.
                                                </div>
                                                
                                                <!-- Mostrar comprovativo -->
                                                <div class="mb-3">
                                                    <p><strong>Comprovativo de Pagamento:</strong></p>
                                                    <a href="../<?php echo $inscricao['comprovativo_pagamento']; ?>" target="_blank" class="btn btn-info m-1">
                                                        <i class="fa fa-eye"></i> Visualizar Comprovativo
                                                    </a>
                                                </div>
                                                
                                                <!-- Botões para confirmar/rejeitar pagamento -->
                                                <div class="d-flex flex-wrap">
                                                    <a href="acoes/confirmar_pagamento.php?codigo=<?php echo $inscricao['codigo_inscricao']; ?>" class="btn btn-success m-1">
                                                        <i class="fa fa-check"></i> Confirmar Pagamento
                                                    </a>
                                                    <a href="acoes/rejeitar_pagamento.php?codigo=<?php echo $inscricao['codigo_inscricao']; ?>" class="btn btn-danger m-1">
                                                        <i class="fa fa-times"></i> Rejeitar Pagamento
                                                    </a>
                                                </div>
                                            <?php elseif($pagamento_confirmado): ?>
                                                <!-- Pagamento confirmado -->
                                                <div class="alert alert-success">
                                                    <i class="fa fa-check-circle"></i> Pagamento confirmado em <?php echo date('d/m/Y', strtotime($inscricao['data_pagamento'])); ?>.
                                                </div>
                                                
                                                <!-- Mostrar comprovativo -->
                                                <div class="mb-3">
                                                    <p><strong>Comprovativo de Pagamento:</strong></p>
                                                    <a href="../<?php echo $inscricao['comprovativo_pagamento']; ?>" target="_blank" class="btn btn-info m-1">
                                                        <i class="fa fa-eye"></i> Visualizar Comprovativo
                                                    </a>
                                                </div>
                                                
                                                <!-- Botão de Matrícula -->
                                                <div class="mt-3">
                                                    <h6 class="mb-2">Realizar Matrícula:</h6>
                                                    <a href="realizar-matricula.php?codigo=<?php echo $inscricao['codigo_inscricao']; ?>" class="btn btn-primary btn-block">
                                                        <i class="fa fa-graduation-cap"></i> Matricular Candidato
                                                    </a>
                                                    <small class="text-muted">Ao clicar, você será redirecionado para selecionar a turma.</small>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Estado 2: Inscrição Rejeitada -->
                                        <?php if($inscricao['estado'] == 2): ?>
                                            <div class="alert alert-danger">
                                                <i class="fa fa-times-circle"></i> Esta inscrição foi rejeitada.
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Estado 4: Pagamento Rejeitado -->
                                        <?php if($inscricao['estado'] == 4): ?>
                                            <div class="alert alert-danger">
                                                <i class="fa fa-times-circle"></i> O comprovativo de pagamento foi rejeitado.
                                            </div>
                                            
                                            <!-- Mostrar comprovativo rejeitado -->
                                            <?php if(!empty($inscricao['comprovativo_pagamento'])): ?>
                                            <div class="mb-3">
                                                <p><strong>Comprovativo Rejeitado:</strong></p>
                                                <a href="../<?php echo $inscricao['comprovativo_pagamento']; ?>" target="_blank" class="btn btn-info m-1">
                                                    <i class="fa fa-eye"></i> Visualizar Comprovativo
                                                </a>
                                            </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Estado 5: Matriculado -->
                                        <?php if($inscricao['estado'] == 5): ?>
                                            <div class="alert alert-success">
                                                <i class="fa fa-check-circle"></i> Candidato já matriculado com sucesso!
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dados do candidato -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="m-0">Dados do Candidato</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3 text-center mb-4">
                                                <?php if(!empty($candidato['foto'])): ?>
                                                    <img src="../<?php echo htmlspecialchars($candidato['foto']); ?>" alt="Foto do Candidato" class="img-fluid rounded" style="max-height: 200px;">
                                                <?php else: ?>
                                                    <div class="alert alert-warning">Sem foto</div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-9">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>Nome:</strong> <?php echo htmlspecialchars($candidato['nome']); ?></p>
                                                        <p><strong>Sexo:</strong> <?php echo $candidato['sexo'] === 'M' ? 'Masculino' : 'Feminino'; ?></p>
                                                        <p><strong>Nacionalidade:</strong> <?php echo htmlspecialchars($candidato['nacionalidade']); ?></p>
                                                        <p><strong>Classe a Frequentar:</strong> <?php echo htmlspecialchars($candidato['classe']); ?>ª Classe</p>
                                                        <p><strong>Período:</strong> 
                                                            <?php 
                                                            $periodo_map = ['manha' => 'Manhã', 'tarde' => 'Tarde', 'noite' => 'Noite'];
                                                            echo $periodo_map[$candidato['periodo']] ?? $candidato['periodo']; 
                                                            ?>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p><strong>Nome do Pai:</strong> <?php echo htmlspecialchars($candidato['nome_pai']); ?></p>
                                                        <p><strong>Nome da Mãe:</strong> <?php echo htmlspecialchars($candidato['nome_mae']); ?></p>
                                                        <p><strong>Morada:</strong> <?php echo htmlspecialchars($candidato['morada']); ?></p>
                                                        <p><strong>Trabalha:</strong> <?php echo $candidato['trabalha'] ? 'Sim' : 'Não'; ?></p>
                                                        <?php if($candidato['trabalha']): ?>
                                                            <p><strong>Tipo de Trabalho:</strong> <?php echo $candidato['tipo_trabalho'] === 'proprio' ? 'Conta Própria' : 'Conta de Outrem'; ?></p>
                                                            <p><strong>Ocupação:</strong> <?php echo htmlspecialchars($candidato['ocupacao'] ?? 'Não informado'); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Informações Encarregado -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="m-0">Dados do Encarregado de Educação</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Nome:</strong> <?php echo htmlspecialchars($candidato['enc_nome']); ?></p>
                                                <p><strong>Parentesco:</strong> <?php echo htmlspecialchars($candidato['enc_parentesco']); ?></p>
                                                <p><strong>Morada:</strong> <?php echo htmlspecialchars($candidato['enc_morada']); ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Telemóvel:</strong> <?php echo htmlspecialchars($candidato['enc_telemovel']); ?></p>
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($candidato['enc_email'] ?? 'Não informado'); ?></p>
                                                <p><strong>Ocupação:</strong> <?php echo htmlspecialchars($candidato['enc_ocupacao']); ?></p>
                                                <p><strong>Empresa:</strong> <?php echo htmlspecialchars($candidato['enc_empresa'] ?? 'Não informado'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Curso e média -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="m-0">Dados do Curso</h5>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Curso:</strong> <?php echo htmlspecialchars($curso['nome']); ?></p>
                                        <p><strong>Sigla:</strong> <?php echo htmlspecialchars($curso['sigla']); ?></p>
                                        <p><strong>Área:</strong> <?php echo htmlspecialchars($curso['campo_area']); ?></p>
                                        <p><strong>Média Final:</strong> <?php echo htmlspecialchars($candidato['media_final']); ?></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="m-0">Documentos</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php if(!empty($candidato['anexo_bi'])): ?>
                                            <p><a href="../<?php echo htmlspecialchars($candidato['anexo_bi']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="fa fa-id-card"></i> Bilhete de Identidade
                                            </a></p>
                                        <?php else: ?>
                                            <p><span class="badge badge-warning">Bilhete de Identidade não enviado</span></p>
                                        <?php endif; ?>
                                        
                                        <?php if(!empty($candidato['anexo_cert'])): ?>
                                            <p><a href="../<?php echo htmlspecialchars($candidato['anexo_cert']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="fa fa-graduation-cap"></i> Certificado de Habilitações
                                            </a></p>
                                        <?php else: ?>
                                            <p><span class="badge badge-warning">Certificado de Habilitações não enviado</span></p>
                                        <?php endif; ?>
                                        
                                        <?php if(!empty($inscricao['comprovativo_pagamento'])): ?>
                                            <p><a href="../<?php echo htmlspecialchars($inscricao['comprovativo_pagamento']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="fa fa-file"></i> Comprovativo de Pagamento
                                            </a></p>
                                        <?php else: ?>
                                            <p><span class="badge badge-warning">Comprovativo de Pagamento não enviado</span></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if(!empty($candidato['observacoes'])): ?>
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="m-0">Observações</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info">
                                            <?php echo nl2br(htmlspecialchars($candidato['observacoes'])); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "footer.php"; ?>
