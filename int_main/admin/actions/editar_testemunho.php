<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["nome"], $_POST["id"])) {
    $nome = trim($_POST["nome"]);
    $descricao = trim($_POST["descricao"] ?? '');
    $funcao = trim($_POST["funcao"] ?? '');
    $id = (int) $_POST["id"];

    $conn = buscaConexao();

    // Verifica se foi enviado um novo ficheiro e processa-o
    $foto = null;
    $diretorio = "../uploads/fotos/testemunhos/";
    if (!file_exists($diretorio)) {
        mkdir($diretorio, 0755, true);
    }

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg','jpeg','png','gif'];
        if (in_array($extensao, $permitidas)) {
            $novo_nome = uniqid() . '.' . $extensao;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $diretorio . $novo_nome)) {
                $foto = 'fotos/testemunhos/' . $novo_nome;
            }
        }
    }

    // Se não foi enviado ficheiro, mantém o valor actual no BD
    if ($foto === null) {
        $stmt = $conn->prepare("SELECT foto FROM testemunho WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();
        $foto = $row['foto'] ?? null;
    }

    $stmt = $conn->prepare("UPDATE testemunho SET nome = ?, descricao = ?, funcao = ?, foto = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nome, $descricao, $funcao, $foto, $id);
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
        $data["testemunho_atualizado"] = $testemunhoAtualizado;
    }
}

echo json_encode($data);
?>