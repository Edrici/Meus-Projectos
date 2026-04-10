<?php
include  "../../autoload.php";
header("Content-Type: application/json"); // Formatação correta para application/json

$data = [];
$data["texto"] = "Ocorreu um erro ao eliminar a sala";
$data["estado"] = "erro";

if(isset($_POST["id"])) {
    // Sanitização dos dados recebidos
    $id = intval($_POST["id"]);
    
    // Conexão com o banco de dados
    $conn = buscaConexao();
    
    // Verificar se a sala existe
    $stmt = $conn->prepare("SELECT id FROM sala WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if($resultado->num_rows == 0) {
        $data["texto"] = "Sala não encontrada";
        echo json_encode($data);
        exit;
    }
    
    // Verificar se a sala está sendo usada por alguma turma (relação)
    $stmt = $conn->prepare("SELECT id FROM turma WHERE sala_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if($resultado->num_rows > 0) {
        $data["texto"] = "Esta sala não pode ser eliminada porque está sendo utilizada por uma ou mais turmas";
        echo json_encode($data);
        exit;
    }
    
    // Eliminar a sala
    $stmt = $conn->prepare("DELETE FROM sala WHERE id = ?");
    $stmt->bind_param("i", $id);
    $eliminar = $stmt->execute();
    $stmt->close();

    if ($eliminar) {
        $data["texto"] = "Sala eliminada com sucesso";
        $data["estado"] = "ok";
    } else {
        $data["texto"] = "Erro ao eliminar sala: " . $conn->error;
    }
} else {
    $data["texto"] = "ID da sala não fornecido";
}

echo json_encode($data);
?>