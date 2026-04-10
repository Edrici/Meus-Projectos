<?php
include  "../../autoload.php";
header("Content-Type: json");


$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["id"])) {
    $id = $_POST["id"];
    
    $conn = buscaConexao();
    
    // Get funcionario data first
    $stmt = $conn->prepare("SELECT pessoa_id FROM funcionario WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $funcionario = $result->fetch_object();
    $pessoa_id = $funcionario->pessoa_id;
    $stmt->close();

    // ELIMINAR USUARIO
    $stmt = $conn->prepare("DELETE FROM usuario WHERE funcionario_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // ELIMINAR FUNCIONARIO
    $stmt = $conn->prepare("DELETE FROM funcionario WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // ELIMINAR PESSOA
    $stmt = $conn->prepare("DELETE FROM pessoa WHERE id = ?");
    $stmt->bind_param("i", $pessoa_id);
    $stmt->execute();
    $stmt->close();

    $data["texto"] = null;
    $data["estado"] = "ok";
}

echo json_encode($data);
?>