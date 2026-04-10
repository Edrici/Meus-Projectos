<?php
/**
 * Redefinir Senha
 * 
 * Script para redefinir a senha de um usuário para o padrão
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

// Validar o ID do usuário
$id = filter_var($_POST["id"], FILTER_SANITIZE_NUMBER_INT);

// Verificar se o usuário existe
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT id, usuario FROM user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    $response["texto"] = "Usuário não encontrado";
    echo json_encode($response);
    exit;
}

// Obter o nome de usuário para criar a senha padrão
$user_data = $result->fetch_assoc();
$nome_usuario = $user_data['usuario'];

// Criar uma senha padrão (usando o nome de usuário + "123")
$senha_padrao = $nome_usuario . "123";
$senha_criptografada = md5($senha_padrao);

// Atualizar a senha do usuário
$stmt = $conn->prepare("UPDATE user SET senha = ? WHERE id = ?");
$stmt->bind_param("si", $senha_criptografada, $id);

if($stmt->execute()) {
    $response["estado"] = "ok";
    $response["texto"] = "Senha redefinida com sucesso para: " . $senha_padrao;
} else {
    $response["texto"] = "Erro ao redefinir senha: " . $conn->error;
}

echo json_encode($response);
?>
