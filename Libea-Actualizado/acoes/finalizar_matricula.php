<?php
/**
 * Finalizar Matrícula
 * 
 * Script para processar os dados complementares da matrícula
 * após aprovação e confirmação de pagamento
 */
include "../autoload.php";
require_once __DIR__ . '/../classes/EmailHelperAsync.php';

header('Content-Type: application/json; charset=utf-8');
$response = array("estado" => "erro", "texto" => "Ocorreu um erro desconhecido");

// Verificar se o código de inscrição foi informado
if(empty($_POST["codigo_inscricao"])) {
    $response["texto"] = "Código de inscrição não fornecido";
    echo json_encode($response);
    exit;
}

// Validar e sanitizar os dados
$codigo_inscricao = htmlspecialchars(trim($_POST["codigo_inscricao"]), ENT_QUOTES, 'UTF-8');
$candidato_id = filter_var($_POST["candidato_id"], FILTER_SANITIZE_NUMBER_INT);

// Verificar se a inscrição existe e está no estado correto (pagamento confirmado)
$inscricao = BuscaInscricao::porCodigo($codigo_inscricao);

if(!$inscricao) {
    $response["texto"] = "Inscrição não encontrada";
    echo json_encode($response);
    exit;
}

if($inscricao['estado'] != 1 || empty($inscricao['data_pagamento'])) {
    $response["texto"] = "Esta inscrição não está habilitada para matrícula";
    echo json_encode($response);
    exit;
}

// Obter dados do candidato para verificação
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT * FROM candidato WHERE id = ?");
$stmt->bind_param("i", $candidato_id);
$stmt->execute();
$candidato = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$candidato) {
    $response["texto"] = "Candidato não encontrado";
    echo json_encode($response);
    exit;
}

// Capturar e sanitizar os dados adicionais
$nome_pai = htmlspecialchars(trim($_POST["nome_pai"] ?? ''), ENT_QUOTES, 'UTF-8');
$nome_mae = htmlspecialchars(trim($_POST["nome_mae"] ?? ''), ENT_QUOTES, 'UTF-8');
$trabalha = filter_var($_POST["trabalha"] ?? 0, FILTER_SANITIZE_NUMBER_INT);
$tipo_trabalho = htmlspecialchars(trim($_POST["tipo_trabalho"] ?? ''), ENT_QUOTES, 'UTF-8');
$ocupacao = htmlspecialchars(trim($_POST["ocupacao"] ?? ''), ENT_QUOTES, 'UTF-8');
$situacao_militar = htmlspecialchars(trim($_POST["situacao_militar"] ?? ''), ENT_QUOTES, 'UTF-8');
$tem_irmaos = filter_var($_POST["tem_irmaos"] ?? 0, FILTER_SANITIZE_NUMBER_INT);
$problemas_medicos = filter_var($_POST["problemas_medicos"] ?? 0, FILTER_SANITIZE_NUMBER_INT);
$apto_ed_fisica = filter_var($_POST["apto_ed_fisica"] ?? 1, FILTER_SANITIZE_NUMBER_INT);

// Dados do encarregado
$enc_nome = htmlspecialchars(trim($_POST["enc_nome"] ?? ''), ENT_QUOTES, 'UTF-8');
$enc_parentesco = htmlspecialchars(trim($_POST["enc_parentesco"] ?? ''), ENT_QUOTES, 'UTF-8');
$enc_morada = htmlspecialchars(trim($_POST["enc_morada"] ?? ''), ENT_QUOTES, 'UTF-8');
$enc_telemovel = htmlspecialchars(trim($_POST["enc_telemovel"] ?? ''), ENT_QUOTES, 'UTF-8');
$enc_email = filter_var($_POST["enc_email"] ?? '', FILTER_SANITIZE_EMAIL);
$enc_empresa = htmlspecialchars(trim($_POST["enc_empresa"] ?? ''), ENT_QUOTES, 'UTF-8');
$enc_ocupacao = htmlspecialchars(trim($_POST["enc_ocupacao"] ?? ''), ENT_QUOTES, 'UTF-8');
$observacoes = htmlspecialchars(trim($_POST["observacoes"] ?? ''), ENT_QUOTES, 'UTF-8');

// Atualizar os dados do candidato
$stmt = $conn->prepare("
    UPDATE candidato SET 
        nome_pai = ?, 
        nome_mae = ?, 
        trabalha = ?, 
        tipo_trabalho = ?, 
        ocupacao = ?, 
        situacao_militar = ?, 
        tem_irmaos = ?, 
        problemas_medicos = ?, 
        apto_ed_fisica = ?
    WHERE id = ?
");
$stmt->bind_param(
    "ssisssiiii", 
    $nome_pai, 
    $nome_mae, 
    $trabalha, 
    $tipo_trabalho, 
    $ocupacao, 
    $situacao_militar, 
    $tem_irmaos, 
    $problemas_medicos, 
    $apto_ed_fisica,
    $candidato_id
);

if(!$stmt->execute()) {
    $response["texto"] = "Erro ao atualizar dados do candidato: " . $conn->error;
    echo json_encode($response);
    exit;
}
$stmt->close();

// Atualizar dados do encarregado de educação
$stmt = $conn->prepare("
    UPDATE candidato SET 
        enc_nome = ?, 
        enc_parentesco = ?, 
        enc_morada = ?, 
        enc_telemovel = ?, 
        enc_email = ?, 
        enc_empresa = ?, 
        enc_ocupacao = ?, 
        observacoes = ?
    WHERE id = ?
");
$stmt->bind_param(
    "ssssssssi", 
    $enc_nome, 
    $enc_parentesco, 
    $enc_morada, 
    $enc_telemovel, 
    $enc_email, 
    $enc_empresa, 
    $enc_ocupacao,
    $observacoes,
    $candidato_id
);

if(!$stmt->execute()) {
    $response["texto"] = "Erro ao atualizar dados do encarregado: " . $conn->error;
    echo json_encode($response);
    exit;
}
$stmt->close();

// Atualizar o estado da inscrição para "matriculado"
$stmt = $conn->prepare("UPDATE inscricao SET estado = 5 WHERE codigo_inscricao = ?");
$stmt->bind_param("s", $codigo_inscricao);

if(!$stmt->execute()) {
    $response["texto"] = "Erro ao atualizar estado da inscrição: " . $conn->error;
    echo json_encode($response);
    exit;
}
$stmt->close();

// Enviar email confirmando a matrícula
$emailHelper = new EmailHelperAsync();
// Usar o email do encarregado de educação, pois a tabela candidato não possui campo para email do próprio candidato
$emailHelper->enviarEmailMatriculaConfirmadaAsync($candidato['enc_email'], $candidato['nome'], $codigo_inscricao, 1); // Prioridade alta

// Resposta de sucesso
$response["estado"] = "ok";
$response["texto"] = "Matrícula finalizada com sucesso!";
$response["codigo"] = $codigo_inscricao;

echo json_encode($response);
?>
