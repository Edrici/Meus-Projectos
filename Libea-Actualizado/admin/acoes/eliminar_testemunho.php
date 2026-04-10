// #codebase
<?php
include  "../../autoload.php";
header("Content-Type: json");


$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["id"])) {
    $id = $_POST["id"];
    
    $conn = buscaConexao();
    $stmt = $conn->prepare("DELETE FROM testemunho WHERE id = ?");
    $stmt->bind_param("i", $id);
    $eliminar = $stmt->execute();
    $stmt->close();

    $data["texto"] = null;
    $data["estado"] = "ok";
}

echo json_encode($data);
?>