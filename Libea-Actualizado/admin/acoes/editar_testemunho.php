<?php
include  "../../autoload.php";
header("Content-Type: json");


$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["nome_autor"])) {
    $nome_autor = $_POST["nome_autor"];
    $cargo = $_POST["cargo"];
    $descricao = $_POST["descricao"];
    $foto = $_POST["foto"];
    $id = $_POST["id"];
    $usuario_id = $_COOKIE["uid"] ?? null;

    $conn = buscaConexao();
    $stmt = $conn->prepare("UPDATE testemunho SET nome_autor = ?, cargo = ?, descricao = ?, foto = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nome_autor, $cargo, $descricao, $foto, $id);
    $update = $stmt->execute();
    $stmt->close();

    if ($update) {
        // Consulta o banco de dados para obter os detalhes completos do testemunho editado
        $stmt = $conn->prepare("SELECT * FROM testemunho WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $testemunhoAtualizado = $result->fetch_assoc();
        $stmt->close();

        $data["texto"] = null;
        $data["estado"] = "ok";

        // Adiciona informações sobre o testemunho editado ao JSON
        $data["testemunho_atualizado"] = $testemunhoAtualizado;
    }
}

echo json_encode($data);
?>