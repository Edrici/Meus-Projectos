<?php
header("Content-Type: application/json");
include  "../../autoload.php";

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["id"])) {
    $id = (int) $_POST["id"];

    $conn = buscaConexao();
    $stmt = $conn->prepare("DELETE FROM projecto WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        if ($ok) {
            $data["texto"] = null;
            $data["estado"] = "ok";
        } else {
            $data["texto"] = 'Erro ao eliminar: ' . $stmt->error;
            error_log('[eliminar_projecto] execute error: ' . $stmt->error);
        }
        $stmt->close();
    } else {
        $data["texto"] = 'Erro prepare: ' . $conn->error;
        error_log('[eliminar_projecto] prepare error: ' . $conn->error);
    }
}

echo json_encode($data);



?>