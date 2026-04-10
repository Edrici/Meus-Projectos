<?php
include  "../autoload.php";
header("Content-Type: json");


$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["nome"])) {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $usuario = $_POST["usuario"];
    $senha = md5($_POST["senha"]);
    $tipo = 1;
    
    $conn = buscaConexao();
    $stmt = $conn->prepare("INSERT INTO user (nome, email, usuario, senha, nivel_acesso) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $nome, $email, $usuario, $senha, $tipo);
    $insere = $stmt->execute();
    $stmt->close();

    $data["texto"] = null;
    $data["estado"] = "ok";
}

echo json_encode($data);
?>
