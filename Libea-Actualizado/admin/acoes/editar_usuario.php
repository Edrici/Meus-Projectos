<?php
/**
 * Editar Usuário
 * 
 * Script para editar informações de um usuário existente no sistema
 */
require "../../autoload.php";

header('Content-Type: application/json; charset=utf-8');
$response = array("estado" => "erro", "texto" => "Ocorreu um erro desconhecido");

// Verificar se o usuário está logado e tem permissão
if(!utils::estaLogado()) {
    $response["texto"] = "Não tem permissão para executar esta ação";
    echo json_encode($response);
    exit;
}

// Verificar se o ID do usuário foi fornecido
if(empty($_POST["id"])) {
    $response["texto"] = "ID do usuário não fornecido";
    echo json_encode($response);
    exit;
}

// Verificar se os campos obrigatórios foram enviados
if(empty($_POST["nome"]) || empty($_POST["email"]) || empty($_POST["usuario"]) || empty($_POST["nivel_acesso"])) {
    $response["texto"] = "Todos os campos são obrigatórios";
    echo json_encode($response);
    exit;
}

// Validar e sanitizar os dados de entrada
$id = filter_var($_POST["id"], FILTER_SANITIZE_NUMBER_INT);
$nome = htmlspecialchars(trim($_POST["nome"]), ENT_QUOTES, 'UTF-8');
$email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
$usuario = htmlspecialchars(trim($_POST["usuario"]), ENT_QUOTES, 'UTF-8');
$nivel_acesso = filter_var($_POST["nivel_acesso"], FILTER_SANITIZE_NUMBER_INT);

// Validar o formato do e-mail
if(!$email) {
    $response["texto"] = "O formato do e-mail é inválido";
    echo json_encode($response);
    exit;
}

// Verificar se o nível de acesso é válido
if(!in_array($nivel_acesso, ['1', '2', '3', '4'])) {
    $response["texto"] = "Nível de acesso inválido";
    echo json_encode($response);
    exit;
}

// Verificar se o usuário existe
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT id FROM user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    $response["texto"] = "Usuário não encontrado";
    echo json_encode($response);
    exit;
}

// Verificar se o e-mail já está em uso por outro usuário
$stmt = $conn->prepare("SELECT id FROM user WHERE email = ? AND id != ?");
$stmt->bind_param("si", $email, $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $response["texto"] = "Este e-mail já está em uso por outro usuário";
    echo json_encode($response);
    exit;
}

// Verificar se o nome de usuário já está em uso por outro usuário
$stmt = $conn->prepare("SELECT id FROM user WHERE usuario = ? AND id != ?");
$stmt->bind_param("si", $usuario, $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $response["texto"] = "Este nome de usuário já está em uso";
    echo json_encode($response);
    exit;
}

// Atualizar as informações do usuário
$stmt = $conn->prepare("UPDATE user SET nome = ?, email = ?, usuario = ?, nivel_acesso = ? WHERE id = ?");
$stmt->bind_param("ssssi", $nome, $email, $usuario, $nivel_acesso, $id);

if($stmt->execute()) {
    $response["estado"] = "ok";
    $response["texto"] = "Informações atualizadas com sucesso";
} else {
    $response["texto"] = "Erro ao atualizar usuário: " . $conn->error;
}

echo json_encode($response);
?>
