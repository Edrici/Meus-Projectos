<?php
include "../autoload.php";
$titulo = "Gestão de Inscrições";
include "head.php";

// Verifica se o usuário está logado
if(!utils::estaLogado()){
    header("Location: login.php");
    exit;
}

// Parâmetros de paginação e busca
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

// Construir condições SQL
$condicoes = "";
if(!empty($estado)){
    if($estado == 'pendente'){
        $condicoes .= " AND i.estado = 0"; // 0 = pendente
    }
    elseif($estado == 'aprovado'){
        // Mostrar tanto as inscrições aprovadas (estado=1) quanto as que têm comprovativo enviado
        $condicoes .= " AND i.estado = 1"; 
    }
    elseif($estado == 'rejeitado'){
        $condicoes .= " AND i.estado = 2"; // 2 = rejeitado
    }
    elseif($estado == 'pagamento_pendente'){
        // Inscrições aprovadas (estado=1) sem comprovativo
        $condicoes .= " AND i.estado = 1 AND (i.comprovativo_pagamento IS NULL OR i.comprovativo_pagamento = '')";
    }
    elseif($estado == 'pagamento_pago'){
        // Inscrições com data_pagamento preenchida (pagamento confirmado pelo admin)
        $condicoes .= " AND i.data_pagamento IS NOT NULL";
    }
    elseif($estado == 'pagamento_rejeitado'){
        $condicoes .= " AND i.estado = 4"; // 4 = pagamento rejeitado
    }
    elseif($estado == 'matriculado'){
        $condicoes .= " AND i.estado = 5"; // 5 = matriculado
    }
}

if(!empty($busca)){
    $condicoes .= " AND (i.codigo_inscricao LIKE '%$busca%' OR ca.nome LIKE '%$busca%')";
}

// Buscar inscrições usando a classe utils
$inscricoes = utils::buscaInscricoes($pagina, $condicoes, 10);
?>

<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Gestão de Inscrições</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="index.php"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Inscrições</li>
            </ul>
        </div>	
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Inscrições</h4>
                    </div>
                    <div class="widget-inner">
                        <!-- Estilos CSS para a tabela -->
                        <style>
                            .nowrap {
                                white-space: nowrap;
                                overflow: hidden;
                                text-overflow: ellipsis;
                                max-width: 200px;
                            }
                            .table-responsive {
                                overflow-x: auto;
                            }
                            .table th, .table td {
                                vertical-align: middle;
                            }
                            .btn-group-sm .btn {
                                margin-right: 3px;
                                margin-bottom: 3px;
                            }
                            @media (max-width: 768px) {
                                .nowrap {
                                    max-width: 100px;
                                }
                            }
                        </style>
                        
                        <!-- Filtros -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <form method="get" class="form-inline">
                                    <div class="input-group">
                                        <input type="text" name="busca" class="form-control mb-3" placeholder="Buscar por código ou nome..." value="<?php echo htmlspecialchars($busca); ?>">
                                     
                                        <select name="estado" class="form-control mb-3">
                                            <option value="">Todos os estados</option>
                                            <option value="pendente" <?php echo $estado == 'pendente' ? 'selected' : ''; ?>>Pendentes</option>
                                            <option value="aprovado" <?php echo $estado == 'aprovado' ? 'selected' : ''; ?>>Aprovados</option>
                                            <option value="rejeitado" <?php echo $estado == 'rejeitado' ? 'selected' : ''; ?>>Rejeitados</option>
                                            <option value="pagamento_pendente" <?php echo $estado == 'pagamento_pendente' ? 'selected' : ''; ?>>Pagamento Pendente</option>
                                            <option value="pagamento_pago" <?php echo $estado == 'pagamento_pago' ? 'selected' : ''; ?>>Pagamento Confirmado</option>
                                            <option value="pagamento_rejeitado" <?php echo $estado == 'pagamento_rejeitado' ? 'selected' : ''; ?>>Pagamento Rejeitado</option>
                                            <option value="matriculado" <?php echo $estado == 'matriculado' ? 'selected' : ''; ?>>Matriculados</option>
                                        </select>
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">Filtrar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Mensagens de alerta -->
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success">
                                <?php 
                                $success = $_GET['success'];
                                if($success == 'aprovada') {
                                    echo 'Inscrição aprovada com sucesso!';
                                    if(isset($_GET['email'])) {
                                        if($_GET['email'] == 'enviado') {
                                            echo ' Email enviado ao candidato.';
                                        } elseif($_GET['email'] == 'falha') {
                                            echo ' Não foi possível enviar o email ao candidato.';
                                        } elseif($_GET['email'] == 'sem_email') {
                                            echo ' Candidato não possui email cadastrado.';
                                        }
                                    }
                                } elseif($success == 'rejeitada') {
                                    echo 'Inscrição rejeitada com sucesso!';
                                    if(isset($_GET['email'])) {
                                        if($_GET['email'] == 'enviado') {
                                            echo ' Email enviado ao candidato.';
                                        } elseif($_GET['email'] == 'falha') {
                                            echo ' Não foi possível enviar o email ao candidato.';
                                        } elseif($_GET['email'] == 'sem_email') {
                                            echo ' Candidato não possui email cadastrado.';
                                        }
                                    }
                                } elseif($success == 'pagamento_confirmado') {
                                    echo 'Pagamento confirmado com sucesso!';
                                    if(isset($_GET['email'])) {
                                        if($_GET['email'] == 'enviado') {
                                            echo ' Email enviado ao candidato.';
                                        } elseif($_GET['email'] == 'falha') {
                                            echo ' Não foi possível enviar o email ao candidato.';
                                        } elseif($_GET['email'] == 'sem_email') {
                                            echo ' Candidato não possui email cadastrado.';
                                        }
                                    }
                                } elseif($success == 'pagamento_rejeitado') {
                                    echo 'Pagamento rejeitado com sucesso!';
                                    if(isset($_GET['email'])) {
                                        if($_GET['email'] == 'enviado') {
                                            echo ' Email enviado ao candidato.';
                                        } elseif($_GET['email'] == 'falha') {
                                            echo ' Não foi possível enviar o email ao candidato.';
                                        } elseif($_GET['email'] == 'sem_email') {
                                            echo ' Candidato não possui email cadastrado.';
                                        }
                                    }
                                } elseif($success == 'matricula_realizada') {
                                    echo 'Matrícula realizada com sucesso! O candidato agora é um aluno do curso.';
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger">
                                <?php 
                                $error = $_GET['error'];
                                if($error == 'inscricao_nao_encontrada') {
                                    echo 'Inscrição não encontrada!';
                                } elseif($error == 'inscricao_nao_elegivel') {
                                    echo 'Esta inscrição não está elegível para matrícula!';
                                } elseif($error == 'inscricao_pendente') {
                                    echo '<strong>Atenção:</strong> Não é possível realizar a matrícula porque a inscrição ainda está pendente. Primeiro, aprove a inscrição.';
                                } elseif($error == 'pagamento_pendente') {
                                    echo '<strong>Atenção:</strong> Não é possível realizar a matrícula porque o pagamento ainda não foi confirmado. Primeiro, confirme o pagamento.';
                                } elseif($error == 'pagamento_em_analise') {
                                    echo '<strong>Atenção:</strong> Não é possível realizar a matrícula porque o comprovativo de pagamento ainda está em análise. Por favor, verifique o comprovativo e confirme o pagamento.';
                                } elseif($error == 'inscricao_rejeitada') {
                                    echo 'Não é possível realizar a matrícula porque a inscrição foi rejeitada.';
                                } elseif($error == 'pagamento_rejeitado') {
                                    echo 'Não é possível realizar a matrícula porque o pagamento foi rejeitado.';
                                } elseif($error == 'ja_matriculado') {
                                    echo 'Este candidato já está matriculado.';
                                } elseif($error == 'erro_ao_aprovar') {
                                    echo 'Erro ao aprovar a inscrição. Tente novamente.';
                                } elseif($error == 'erro_ao_rejeitar') {
                                    echo 'Erro ao rejeitar a inscrição. Tente novamente.';
                                } elseif($error == 'erro_ao_confirmar_pagamento') {
                                    echo 'Erro ao confirmar o pagamento. Tente novamente.';
                                } elseif($error == 'erro_ao_rejeitar_pagamento') {
                                    echo 'Erro ao rejeitar o pagamento. Tente novamente.';
                                } elseif($error == 'parametros_faltando') {
                                    echo 'Parâmetros necessários não foram fornecidos.';
                                } else {
                                    echo 'Ocorreu um erro desconhecido.';
                                }
                                ?>
                            </div>
                        <?php endif; ?>

                        <!-- Tabela de Inscrições -->
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Código</th>
                                        <th scope="col">Candidato</th>
                                        <th scope="col">Curso</th>
                                        <th scope="col">Data</th>
                                        <th scope="col">Estado Inscrição</th>
                                        <th scope="col">Estado Pagamento</th>
                                        <th scope="col">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($inscricoes['data']) > 0): ?>
                                        <?php foreach($inscricoes['data'] as $inscricao_data): ?>
                                            <?php 
                                            // Criar instância da classe Inscricao
                                            $inscricao = new Inscricao($inscricao_data['id']);
                                            ?>
                                            <tr id="inscricao<?php echo $inscricao->id; ?>">
                                                <td class="nowrap"><?php echo htmlspecialchars($inscricao->codigo_inscricao); ?></td>
                                                <td class="nowrap"><?php echo htmlspecialchars($inscricao->candidato_nome); ?></td>
                                                <td class="nowrap"><?php echo htmlspecialchars($inscricao->curso_nome); ?></td>
                                                <td class="nowrap"><?php echo date('d/m/Y', strtotime($inscricao->data_criacao)); ?></td>
                                                <td class="nowrap"><?php echo $inscricao->getEstadoBadge(); ?></td>
                                                <td class="nowrap"><?php echo $inscricao->getEstadoPagamentoBadge(); ?></td>
                                                <td class="nowrap">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                        <!-- Botão para visualizar detalhes (sempre visível) -->
                                                        <a href="inscricao-detalhes.php?codigo=<?php echo $inscricao->codigo_inscricao; ?>" class="btn">
                                                            <i class="fa fa-eye"></i> Detalhes
                                                        </a>
                                                        
                                                        <!-- Estado 0: Pendentes - Aprovar/Rejeitar -->
                                                        <?php if($inscricao->estado == 0): ?>
                                                            <button onclick="aprovarInscricao('<?php echo $inscricao->codigo_inscricao; ?>')" class="btn btn-success">
                                                                <i class="fa fa-check"></i> Aprovar
                                                            </button>
                                                            <button onclick="rejeitarInscricao('<?php echo $inscricao->codigo_inscricao; ?>')" class="btn btn-danger">
                                                                <i class="fa fa-times"></i> Rejeitar
                                                            </button>
                                                        <?php endif; ?>
                                                        
                                                        <!-- Estado 1: Aprovados - Verificar se tem comprovativo -->
                                                        <?php if($inscricao->estado == 1): ?>
                                                            <?php 
                                                            // Verificar se tem comprovativo e se não tem data_pagamento
                                                            $tem_comprovativo = !empty($inscricao->comprovativo_pagamento);
                                                            $pagamento_confirmado = !empty($inscricao->data_pagamento);
                                                            
                                                            // Mostrar botões de confirmar/rejeitar pagamento apenas se tiver comprovativo e não tiver pagamento confirmado
                                                            if($tem_comprovativo && !$pagamento_confirmado):
                                                            ?>
                                                                <button onclick="confirmarPagamento('<?php echo $inscricao->codigo_inscricao; ?>')" class="btn btn-success">
                                                                    <i class="fa fa-check"></i> Confirmar Pagamento
                                                                </button>
                                                                <button onclick="rejeitarPagamento('<?php echo $inscricao->codigo_inscricao; ?>')" class="btn btn-danger">
                                                                    <i class="fa fa-times"></i> Rejeitar Pagamento
                                                                </button>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                        
                                                        <!-- Botão para realizar matrícula (apenas se o pagamento estiver confirmado) -->
                                                        <?php if(!empty($inscricao->data_pagamento)): ?>
                                                            <a href="realizar-matricula.php?codigo=<?php echo $inscricao->codigo_inscricao; ?>" class="btn btn-primary">
                                                                <i class="fa fa-graduation-cap"></i> Matricular
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Nenhuma inscrição encontrada</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginação -->
                        <?php if($inscricoes['paginas'] > 1): ?>
                            <div class="mt-3">
                                <ul class="pagination justify-content-center">
                                    <?php for($i = 1; $i <= $inscricoes['paginas']; $i++): ?>
                                        <li class="page-item <?php echo $i == $pagina ? 'active' : ''; ?>">
                                            <a class="page-link" href="?pagina=<?php echo $i; ?>&estado=<?php echo $estado; ?>&busca=<?php echo $busca; ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal de Confirmação -->
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalTitle">Confirmação</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="confirmModalBody">
                Deseja realmente prosseguir com esta ação?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondry" data-dismiss="modal">Cancelar</button>
                <a href="#" class="btn btn-primary" id="confirmModalBtn">Confirmar</a>
            </div>
        </div>
    </div>
</div>

<script>
// Função para mostrar o modal de confirmação
function showConfirmModal(title, message, actionUrl) {
    document.getElementById('confirmModalTitle').innerText = title;
    document.getElementById('confirmModalBody').innerText = message;
    document.getElementById('confirmModalBtn').href = actionUrl;
    $('#confirmModal').modal('show');
}

// Funções para ações de inscrição
function aprovarInscricao(codigo) {
    showConfirmModal(
        'Aprovar Inscrição', 
        'Deseja aprovar esta inscrição? Um email será enviado ao candidato com informações para pagamento.',
        'acoes/aprovar_inscricao.php?codigo=' + codigo
    );
}

function rejeitarInscricao(codigo) {
    showConfirmModal(
        'Rejeitar Inscrição', 
        'Deseja rejeitar esta inscrição? Esta ação não pode ser desfeita.',
        'acoes/rejeitar_inscricao.php?codigo=' + codigo
    );
}

function confirmarPagamento(codigo) {
    showConfirmModal(
        'Confirmar Pagamento', 
        'Deseja confirmar o pagamento desta inscrição? O candidato será notificado.',
        'acoes/confirmar_pagamento.php?codigo=' + codigo
    );
}

function rejeitarPagamento(codigo) {
    showConfirmModal(
        'Rejeitar Pagamento', 
        'Deseja rejeitar o comprovativo de pagamento? O candidato será notificado.',
        'acoes/rejeitar_pagamento.php?codigo=' + codigo
    );
}
</script>

<?php include "footer.php"; ?>
