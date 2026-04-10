<?php

include "../autoload.php";
require_once 'auth.php';

if (!verificaAutenticacao()) {
    header("Location: login.php");
    exit();
}



$titulo = "Dashboard";
include "head.php";

// Buscar estatísticas do sistema
$conn = buscaConexao();

// Total de inscrições
$query = $conn->query("SELECT COUNT(*) as total FROM inscricao");
$total_inscricoes = $query->fetch_assoc()['total'];

// Inscrições pendentes
$query = $conn->query("SELECT COUNT(*) as total FROM inscricao WHERE estado = 'pendente'");
$inscricoes_pendentes = $query->fetch_assoc()['total'];

// Inscrições aprovadas
$query = $conn->query("SELECT COUNT(*) as total FROM inscricao WHERE estado = 'aprovado'");
$inscricoes_aprovadas = $query->fetch_assoc()['total'];

// Pagamentos confirmados
$query = $conn->query("SELECT COUNT(*) as total FROM inscricao WHERE estado_pagamento = 'pago'");
$pagamentos_confirmados = $query->fetch_assoc()['total'];

// Total de alunos matriculados
$query = $conn->query("SELECT COUNT(*) as total FROM aluno");
$total_alunos = $query->fetch_assoc()['total'];

// Total de cursos
$query = $conn->query("SELECT COUNT(*) as total FROM curso");
$total_cursos = $query->fetch_assoc()['total'];

// Total de turmas
$query = $conn->query("SELECT COUNT(*) as total FROM turma");
$total_turmas = $query->fetch_assoc()['total'];

// Distribuição de candidatos por curso
$query = $conn->query("
    SELECT c.nome, COUNT(i.id) as total 
    FROM inscricao i 
    JOIN curso c ON i.curso_id = c.id 
    GROUP BY c.id 
    ORDER BY total DESC 
    LIMIT 5
");
$cursos_populares = [];
while($row = $query->fetch_assoc()) {
    $cursos_populares[] = $row;
}

// Inscrições recentes - usando prepared statement para segurança
$stmt = $conn->prepare("
    SELECT i.id, i.codigo_inscricao, i.candidato_id, c.nome as curso_nome, i.data_criacao, i.estado
    FROM inscricao i
    JOIN curso c ON i.curso_id = c.id
    ORDER BY i.data_criacao DESC
    LIMIT 5
");
$stmt->execute();
$inscricoes_result = $stmt->get_result();
$inscricoes_recentes = [];

while($row = $inscricoes_result->fetch_assoc()) {
    // Buscar informações do candidato usando prepared statement
    $candidato_stmt = $conn->prepare("SELECT * FROM candidato WHERE id = ?");
    $candidato_stmt->bind_param("i", $row['candidato_id']);
    $candidato_stmt->execute();
    $candidato_result = $candidato_stmt->get_result();
    $candidato = $candidato_result->fetch_assoc();
    $candidato_stmt->close();
    
    // Adicionar informações relevantes ao array
    if ($candidato) {
        // Se existe um campo nome no candidato ou usa o nome do encarregado
        $row['candidato_nome'] = isset($candidato['enc_nome']) ? 
            htmlspecialchars($candidato['enc_nome']) : 
            'Candidato #' . $row['candidato_id'];
    } else {
        $row['candidato_nome'] = 'Candidato #' . $row['candidato_id'];
    }
    
    $inscricoes_recentes[] = $row;
}
$stmt->close();
?>

<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Dashboard</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Dashboard</li>
            </ul>
        </div>

        <!-- Cards de estatísticas -->
        <div class="row">
            <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
                <div class="widget-card widget-bg1">
                    <div class="wc-item">
                        <h4 class="wc-title">
                            Total de Inscrições
                        </h4>
                        <span class="wc-des">
                            Todas as inscrições
                        </span>
                        <span class="wc-stats">
                            <span class="counter"><?php echo $total_inscricoes; ?></span>
                        </span>
                        <div class="progress wc-progress">
                            <div class="progress-bar" role="progressbar" style="width: 100%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span class="wc-progress-bx">
                            <span class="wc-change">
                                Inscrições Pendentes
                            </span>
                            <span class="wc-number ml-auto">
                                <?php echo $inscricoes_pendentes; ?>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
                <div class="widget-card widget-bg2">
                    <div class="wc-item">
                        <h4 class="wc-title">
                            Inscrições Aprovadas
                        </h4>
                        <span class="wc-des">
                            Aguardando pagamento
                        </span>
                        <span class="wc-stats">
                            <span class="counter"><?php echo $inscricoes_aprovadas; ?></span>
                        </span>
                        <div class="progress wc-progress">
                            <div class="progress-bar" role="progressbar" style="width: <?php echo ($total_inscricoes > 0) ? ($inscricoes_aprovadas / $total_inscricoes * 100) : 0; ?>%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span class="wc-progress-bx">
                            <span class="wc-change">
                                Taxa de Aprovação
                            </span>
                            <span class="wc-number ml-auto">
                                <?php echo ($total_inscricoes > 0) ? round($inscricoes_aprovadas / $total_inscricoes * 100) : 0; ?>%
                            </span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
                <div class="widget-card widget-bg3">
                    <div class="wc-item">
                        <h4 class="wc-title">
                            Pagamentos Confirmados
                        </h4>
                        <span class="wc-des">
                            Prontos para matrícula
                        </span>
                        <span class="wc-stats">
                            <span class="counter"><?php echo $pagamentos_confirmados; ?></span>
                        </span>
                        <div class="progress wc-progress">
                            <div class="progress-bar" role="progressbar" style="width: <?php echo ($inscricoes_aprovadas > 0) ? ($pagamentos_confirmados / $inscricoes_aprovadas * 100) : 0; ?>%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span class="wc-progress-bx">
                            <span class="wc-change">
                                Taxa de Conversão
                            </span>
                            <span class="wc-number ml-auto">
                                <?php echo ($inscricoes_aprovadas > 0) ? round($pagamentos_confirmados / $inscricoes_aprovadas * 100) : 0; ?>%
                            </span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 col-xl-3 col-sm-6 col-12">
                <div class="widget-card widget-bg4">
                    <div class="wc-item">
                        <h4 class="wc-title">
                            Alunos Matriculados
                        </h4>
                        <span class="wc-des">
                            Total de matrículas
                        </span>
                        <span class="wc-number ml-auto">
                            <span class=" counter"><?php echo $total_alunos; ?></span>
                        </span>
                        <div class="progress wc-progress">
                            <div class="progress-bar" role="progressbar" style="width: <?php echo ($total_inscricoes > 0) ? ($total_alunos / $total_inscricoes * 100) : 0; ?>%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span class="wc-progress-bx">
                            <span class="wc-change">
                                Cursos Disponíveis
                            </span>
                            <span class="wc-number ml-auto">
                                <?php echo $total_cursos; ?>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Gráfico de Distribuição por Curso -->
            <div class="col-lg-8 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Inscrições Recentes</h4>
                    </div>
                    <div class="widget-inner">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Candidato</th>
                                        <th>Curso</th>
                                        <th>Data</th>
                                        <th>Estado</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($inscricoes_recentes)): ?>
                                        <?php foreach($inscricoes_recentes as $inscricao): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($inscricao['codigo_inscricao']); ?></td>
                                                <td><?php echo htmlspecialchars($inscricao['candidato_nome']); ?></td>
                                                <td><?php echo htmlspecialchars($inscricao['curso_nome']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($inscricao['data_criacao'])); ?></td>
                                                <td>
                                                    <?php 
                                                    switch($inscricao['estado']) {
                                                        case 'pendente':
                                                            echo '<span class="badge badge-warning">Pendente</span>';
                                                            break;
                                                        case 'aprovado':
                                                            echo '<span class="badge badge-success">Aprovado</span>';
                                                            break;
                                                        case 'rejeitado':
                                                            echo '<span class="badge badge-danger">Rejeitado</span>';
                                                            break;
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="inscricao-detalhes.php?codigo=<?php echo $inscricao['codigo_inscricao']; ?>" class="btn btn-sm btn-info">
                                                        <i class="fa fa-eye"></i> Ver
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">Nenhuma inscrição recente</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="inscricoes.php" class="btn btn-outline-primary">Ver Todas as Inscrições</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Estatísticas Rápidas e Cursos Populares -->
            <div class="col-lg-4 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Cursos Populares</h4>
                    </div>
                    <div class="widget-inner">
                        <?php if(!empty($cursos_populares)): ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Curso</th>
                                            <th>Inscrições</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($cursos_populares as $curso): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($curso['nome']); ?></td>
                                                <td><span class="badge badge-success"><?php echo $curso['total']; ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                Nenhum dado disponível
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="widget-box mt-4">
                    <div class="wc-title">
                        <h4>Estatísticas do Sistema</h4>
                    </div>
                    <div class="widget-inner">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total de Cursos
                                <span class="badge badge-primary badge-pill"><?php echo $total_cursos; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Total de Turmas
                                <span class="badge badge-primary badge-pill"><?php echo $total_turmas; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Inscrições Pendentes
                                <span class="badge badge-warning badge-pill"><?php echo $inscricoes_pendentes; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Pagamentos Pendentes
                                <span class="badge badge-info badge-pill"><?php echo $inscricoes_aprovadas - $pagamentos_confirmados; ?></span>
                            </li>
                        </ul>
                        
                        <div class="text-center mt-3">
                            <a href="inscricoes.php?estado=pendente" class="btn btn-outline-warning">
                                <i class="fa fa-list"></i> Pendentes
                            </a>
                            <a href="inscricoes.php?estado=aprovado" class="btn btn-outline-success">
                                <i class="fa fa-check"></i> Aprovados
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "footer.php"; ?>