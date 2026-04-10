<?php
include "./autoload.php";
$titulo = "Confirmação de Matrícula";
include "./head3.php";

// Verificar se o código foi fornecido
if(!isset($_GET['codigo'])) {
    header("Location: ./");
    exit;
}

$codigo = htmlspecialchars($_GET['codigo'] ?? '');
$inscricao = BuscaInscricao::porCodigo($codigo);

if(!$inscricao) {
    header("Location: ./?erro=inscricao_nao_encontrada");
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

<!-- Content -->
<div class="page-content bg-white">
    <!-- inner page banner -->
    <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
        <div class="container">
            <div class="page-banner-entry">
                <h1 class="text-white">Matrícula Confirmada</h1>
            </div>
        </div>
    </div>
    <!-- Breadcrumb row -->
    <div class="breadcrumb-row">
        <div class="container">
            <ul class="list-inline">
                <li><a href="./">Início</a></li>
                <li>Confirmação de Matrícula</li>
            </ul>
        </div>
    </div>
    <!-- Breadcrumb row END -->

    <div class="content-block">
        <div class="section-area section-sp1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="card border-0 shadow">
                            <div class="card-body text-center p-5">
                                <i class="fa fa-check-circle text-success" style="font-size: 80px;"></i>
                                
                                <h2 class="mt-4">Matrícula Realizada com Sucesso!</h2>
                                
                                <div class="my-4">
                                    <p class="lead">Olá <strong><?php echo htmlspecialchars($candidato['nome']); ?></strong>,</p>
                                    <p>Sua matrícula para o curso <strong><?php echo htmlspecialchars($curso['nome']); ?></strong> foi concluída com sucesso.</p>
                                    <p>Em breve você receberá informações sobre sua turma e o início das aulas.</p>
                                </div>
                                
                                <div class="alert alert-info mt-4">
                                    <h4 class="alert-heading">Informações Importantes</h4>
                                    <p>Guarde seu código de inscrição: <strong><?php echo htmlspecialchars($codigo); ?></strong></p>
                                    <p>Com ele você poderá consultar o status da sua matrícula a qualquer momento.</p>
                                </div>
                                
                                <div class="mt-5">
                                    <a href="./" class="btn">Voltar para o início</a>
                                    <a href="./consultar-inscricao.php" class="btn btn-primary ml-2">Consultar situação</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "./footer.php"; ?>
