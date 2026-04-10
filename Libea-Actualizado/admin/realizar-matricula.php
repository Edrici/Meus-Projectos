<?php
include "../autoload.php";
$titulo = "Realizar Matrícula";
include "head.php";

// Verificar se o usuário está logado
if(!utils::estaLogado()){
    header("Location: login.php");
    exit;
}

// Verificar se o código foi fornecido
if(!isset($_GET['codigo'])) {
    header("Location: inscricoes.php?error=parametros_faltando");
    exit;
}

$codigo = htmlspecialchars($_GET['codigo']);

// Buscar dados da inscrição
$inscricao = utils::buscaInscricaoPorCodigo($codigo);

if(!$inscricao) {
    header("Location: inscricoes.php?error=inscricao_nao_encontrada");
    exit;
}

// Buscar dados do candidato
$candidato = utils::buscaCandidatoPorId($inscricao['candidato_id']);

// Verificar se a inscrição é válida para matrícula (pagamento confirmado)
if(empty($inscricao['data_pagamento'])) {
    header("Location: inscricoes.php?error=pagamento_em_analise");
    exit;
}

// Verificar se já existe matrícula para esta inscrição
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT m.id FROM matricula m 
                        JOIN aluno a ON m.aluno_id = a.id 
                        WHERE a.candidato_id = ?");
$stmt->bind_param("i", $inscricao['candidato_id']);
$stmt->execute();
$result = $stmt->get_result();
$matricula_existente = $result->fetch_assoc();
$stmt->close();

if($matricula_existente) {
    header("Location: inscricoes.php?error=matricula_existente");
    exit;
}

// Buscar turmas disponíveis para o curso
$condicoes = " AND t.curso_id = " . $inscricao['curso_id'];
$buscaTurma = utils::buscaTurma(1,"",100000);

// Processar o formulário quando enviado
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // O processamento será feito pelo arquivo acoes/realizar_matricula.php
    // Apenas exibir o formulário aqui
}

?>

<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Realizar Matrícula</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="index.php"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li><a href="inscricoes.php">Inscrições</a></li>
                <li>Realizar Matrícula</li>
            </ul>
        </div>
        
        <div class="row">
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Realizar Matrícula</h4>
                    </div>
                    <div class="widget-inner">
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                        <?php endif; ?>
                        
                        <!-- Informações da Inscrição -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Informações da Inscrição</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Código:</strong> <?php echo $inscricao['codigo_inscricao']; ?></p>
                                        <p><strong>Curso:</strong> <?php echo $inscricao['curso_nome']; ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Candidato:</strong> <?php echo $candidato['nome']; ?></p>
                                        <p><strong>Data de Inscrição:</strong> <?php echo date('d/m/Y', strtotime($inscricao['data_criacao'])); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Formulário de Matrícula -->
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Formulário de Matrícula</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="../acoes/realizar_matricula.php">
                                    <!-- Campos ocultos para identificação -->
                                    <input type="hidden" name="candidato_id" value="<?php echo $candidato['id']; ?>">
                                    <input type="hidden" name="inscricao_id" value="<?php echo $inscricao['id']; ?>">
                                    <input type="hidden" name="codigo_inscricao" value="<?php echo $inscricao['codigo_inscricao']; ?>">
                                    <input type="hidden" name="curso_id" value="<?php echo $inscricao['curso_id']; ?>">
                                    
                                    <!-- Seleção de Turma -->
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Turma <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <select name="turma_id" class="form-control" required>
                                                <option value="">Selecione uma turma</option>
                                                <?php foreach($buscaTurma["data"] as $t): 
                                                    $turma = new Turma($t["id"]);
                                                    ?>
                                                    <option value="<?php echo $turma->id; ?>">
                                                        <?php echo $turma->sigla . ' - ' . $turma->turno . ' - Curso: ' . $turma->buscaCurso() . ' - Sala: ' . $turma->buscaSala(); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if(empty($buscaTurma["data"])): ?>
                                                <small class="text-danger">Não há turmas disponíveis para este curso.</small>
                                            <?php endif; ?>
                                            <small class="form-text text-muted">A turma inclui informações sobre curso, sala e horário.</small>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group text-center mt-4">
                                        <button type="submit" class="btn btn-primary">Realizar Matrícula</button>
                                        <a href="inscricao-detalhes.php?codigo=<?php echo $codigo; ?>" class="btn btn-secondary ml-2">Voltar</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "../footer.php"; ?>
