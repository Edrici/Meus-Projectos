<?php
/**
 * Eliminar Usuário
 * 
 * Script para excluir um usuário do sistema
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

// Verificar se o ID é de um superadministrador (ID 1) que não deve ser excluído
if($id == 1) {
    $response["texto"] = "Não é possível excluir o usuário administrador principal do sistema";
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

// Verificar se existem outras dependências (ex: segurança, registros de login)
// Primeiro, verificar e limpar registros de segurança
$stmt = $conn->prepare("DELETE FROM seguranca WHERE uid = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Excluir o usuário
$stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
$stmt->bind_param("i", $id);

if($stmt->execute()) {
    $response["estado"] = "ok";
    $response["texto"] = "Usuário excluído com sucesso";
} else {
    $response["texto"] = "Erro ao excluir usuário: " . $conn->error;
}

echo json_encode($response);
?>
