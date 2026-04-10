<?php
include "./autoload.php";
$titulo = "Confirmação de Inscrição";
include "./head2.php";

// Validação e sanitização do código de inscrição
$codigo = isset($_GET['codigo']) ? mysqli_real_escape_string(buscaConexao(), $_GET['codigo']) : '';

// Adicionar validação de existência da inscrição
if (empty($codigo)) {
    header("Location: ./");
    exit;
}

$query = mysqli_query(buscaConexao(), "SELECT i.*, c.nome as curso_nome, ca.nome as candidato_nome, ca.enc_email as email 
                                      FROM inscricao i 
                                      JOIN candidato ca ON i.candidato_id = ca.id
                                      JOIN curso c ON ca.curso_id = c.id 
                                      WHERE i.codigo_inscricao = '$codigo'");

// Verificar se a inscrição existe                                      
$inscricao = mysqli_fetch_assoc($query);
if (!$inscricao) {
    header("Location: ./");
    exit;
}

// Definir o status da inscrição em formato legível
$status_texto = "Em análise";
if ($inscricao['estado'] == 1) {
    $status_texto = "Aprovada";
} elseif ($inscricao['estado'] == 2) {
    $status_texto = "Pagamento confirmado";
} elseif ($inscricao['estado'] == 3) {
    $status_texto = "Matrícula concluída";
} elseif ($inscricao['estado'] == -1) {
    $status_texto = "Rejeitada";
}
?>

<div class="page-content bg-white">
    <div class="section-area section-sp1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fa fa-check-circle text-success fa-5x mb-3"></i>
                            <h3>Inscrição Realizada com Sucesso!</h3>
                            <p>Sua inscrição foi recebida e está sendo analisada pela nossa equipe.</p>
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="alert alert-info">
                                        <p><strong>Candidato:</strong> <?php echo htmlspecialchars($inscricao['candidato_nome']); ?></p>
                                        <p><strong>Curso:</strong> <?php echo htmlspecialchars($inscricao['curso_nome']); ?></p>
                                        <p><strong>Código de Inscrição:</strong> <?php echo htmlspecialchars($inscricao['codigo_inscricao']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($inscricao['email']); ?></p>
                                        <p><strong>Status:</strong> <span class="badge badge-primary"><?php echo $status_texto; ?></span></p>
                                    </div>
                                    <div class="alert alert-warning mt-3">
                                        <h5>Próximos Passos:</h5>
                                        <ol>
                                            <li>Enviamos um e-mail com a confirmação da sua inscrição.</li>
                                            <li>Nossa equipe irá analisar sua candidatura.</li>
                                            <li>Quando sua candidatura for aprovada, você receberá um e-mail com as informações bancárias e o valor da matrícula.</li>
                                            <li>Após realizar o pagamento, você deverá anexar o comprovativo na página de consulta de inscrição.</li>
                                            <li>Aguarde a confirmação do pagamento para finalizar sua matrícula.</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a href="./consultar-inscricao.php?codigo=<?php echo htmlspecialchars($inscricao['codigo_inscricao']); ?>" class="btn btn-primary mr-2">Consultar Inscrição</a>
                                <a href="./" class="btn btn-outline-secondary">Voltar para página inicial</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "./footer.php"; ?>
