<?php
include "../../autoload.php";
require_once __DIR__ . '/../../classes/EmailHelper.php';

// Verificar se o usuário está logado
if(!utils::estaLogado()){
    header("Location: ../login.php");
    exit;
}

// Verificar se o código foi fornecido
if(!isset($_GET['codigo'])) {
    header("Location: ../inscricoes.php?error=parametros_faltando");
    exit;
}

$codigo = htmlspecialchars($_GET['codigo'] ?? '');

// Buscar a inscrição pelo código
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT i.*, c.nome as candidato_nome, c.enc_email as email, c.curso_id, cu.nome as curso_nome
                        FROM inscricao i 
                        JOIN candidato c ON i.candidato_id = c.id
                        JOIN curso cu ON c.curso_id = cu.id
                        WHERE i.codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$stmt->execute();
$result = $stmt->get_result();
$inscricao = $result->fetch_assoc();
$stmt->close();

if(!$inscricao || $inscricao['estado'] != '0') {
    header("Location: ../inscricoes.php?error=inscricao_nao_encontrada");
    exit;
}

// Atualizar o estado da inscrição para aprovado (1)
$stmt = $conn->prepare("UPDATE inscricao SET estado = '1', data_alteracao = NOW() WHERE codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$success = $stmt->execute();
$stmt->close();

if(!$success) {
    header("Location: ../inscricoes.php?error=erro_ao_aprovar");
    exit;
}

// Enviar email ao candidato com os dados bancários
if($inscricao && !empty($inscricao['email'])) {
    $emailHelper = new EmailHelper();
    $enviado = $emailHelper->enviarEmailInscricaoAprovada(
        $inscricao['email'],
        $inscricao['candidato_nome'],
        $codigo
    );
    
    // Redirecionar com a mensagem apropriada
    if($enviado) {
        header("Location: ../inscricoes.php?success=aprovada&email=enviado");
    } else {
        header("Location: ../inscricoes.php?success=aprovada&email=falha");
    }
} else {
    // Redirecionar informando que a inscrição foi aprovada, mas não havia email para enviar
    header("Location: ../inscricoes.php?success=aprovada&email=sem_email");
}
exit;

// #codebase
