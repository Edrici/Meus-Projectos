<?php
/**
 * Adicionar Usuário
 * 
 * Script para adicionar um novo usuário ao sistema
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

// Verificar se os campos obrigatórios foram enviados
if(empty($_POST["nome"]) || empty($_POST["email"]) || empty($_POST["usuario"]) || empty($_POST["senha"]) || empty($_POST["confirmar_senha"]) || empty($_POST["nivel_acesso"])) {
    $response["texto"] = "Todos os campos são obrigatórios";
    echo json_encode($response);
    exit;
}

// Validar e sanitizar os dados de entrada
$nome = htmlspecialchars(trim($_POST["nome"]), ENT_QUOTES, 'UTF-8');
$email = filter_var($_POST["email"], FILTER_VALIDATE_EMAIL);
$usuario = htmlspecialchars(trim($_POST["usuario"]), ENT_QUOTES, 'UTF-8');
$senha = $_POST["senha"];
$confirmar_senha = $_POST["confirmar_senha"];
$nivel_acesso = filter_var($_POST["nivel_acesso"], FILTER_SANITIZE_NUMBER_INT);

// Validar o formato do e-mail
if(!$email) {
    $response["texto"] = "O formato do e-mail é inválido";
    echo json_encode($response);
    exit;
}

// Verificar se as senhas coincidem
if($senha !== $confirmar_senha) {
    $response["texto"] = "As senhas não coincidem";
    echo json_encode($response);
    exit;
}

// Verificar se o nível de acesso é válido
if(!in_array($nivel_acesso, ['1', '2', '3', '4'])) {
    $response["texto"] = "Nível de acesso inválido";
    echo json_encode($response);
    exit;
}

// Verificar se o e-mail já existe
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT id FROM user WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $response["texto"] = "Este e-mail já está em uso por outro usuário";
    echo json_encode($response);
    exit;
}

// Verificar se o nome de usuário já existe
$stmt = $conn->prepare("SELECT id FROM user WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $response["texto"] = "Este nome de usuário já está em uso";
    echo json_encode($response);
    exit;
}

// Criptografar a senha usando MD5 (seguindo o padrão do sistema)
$senha_criptografada = md5($senha);

// Inserir o novo usuário
$stmt = $conn->prepare("INSERT INTO user (nome, email, usuario, senha, nivel_acesso) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nome, $email, $usuario, $senha_criptografada, $nivel_acesso);

if($stmt->execute()) {
    $response["estado"] = "ok";
    $response["texto"] = "Usuário adicionado com sucesso";
    $response["id"] = $conn->insert_id;
} else {
    $response["texto"] = "Erro ao adicionar usuário: " . $conn->error;
}

echo json_encode($response);
?>
