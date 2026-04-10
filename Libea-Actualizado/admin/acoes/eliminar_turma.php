<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    
    $conn = buscaConexao();
    
    // Verificar se a turma existe
    $stmt = $conn->prepare("SELECT id FROM turma WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $data["texto"] = "Turma não encontrada";
        echo json_encode($data);
        exit;
    }
    $stmt->close();
    
    // ELIMINAR TURMA
    $stmt = $conn->prepare("DELETE FROM turma WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $data["texto"] = "Turma eliminada com sucesso";
    $data["estado"] = "ok";
    $conn->close();
}

echo json_encode($data);
?>