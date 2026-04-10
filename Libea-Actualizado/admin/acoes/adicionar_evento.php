<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["titulo"])) {
    $titulo = $_POST["titulo"];
    $descricao = $_POST["descricao"];
    $local = $_POST["local"];
    $hora_inicio = $_POST["hora_inicio"];
    $hora_termino = $_POST["hora_termino"];
    $date = $_POST["data"];
    $data_criacao = date("Y-m-d H:i:s");
    $data_alteracao = date("Y-m-d H:i:s");
    $usuario_id = $_COOKIE["uid"] ?? null;
    
    //verificar e criar diretório se não existir
    $diretorio = "../upload/fotos/eventos/";
    if (!file_exists($diretorio)) {
        mkdir($diretorio, 0777, true);
    }
    
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $extensao = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;
        
        if(move_uploaded_file($_FILES["foto"]["tmp_name"], $diretorio . $novo_nome)) {
            $foto = "upload/fotos/eventos/" . $novo_nome;
            
            $conn = buscaConexao();
            $stmt = $conn->prepare("INSERT INTO evento (titulo, foto, descricao, local, hora_inicio, hora_termino, data, data_criacao, data_alteracao, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssssi", $titulo, $foto, $descricao, $local, $hora_inicio, $hora_termino, $date, $data_criacao, $data_alteracao, $usuario_id);
            $insere = $stmt->execute();
            $novoEventoID = $conn->insert_id;
            $stmt->close();

            if ($insere) {
                // Consulta o evento recém-criado
                $stmt = $conn->prepare("SELECT * FROM evento WHERE id = ?");
                $stmt->bind_param("i", $novoEventoID);
                $stmt->execute();
                $result = $stmt->get_result();
                $novoEvento = $result->fetch_assoc();
                $stmt->close();

                $data["texto"] = null;
                $data["estado"] = "ok";
                $data["novo_evento"] = $novoEvento;
            }
        } else {
            $data["texto"] = "Erro ao fazer upload da imagem";
        }
    } else {
        $data["texto"] = "Nenhuma imagem foi enviada ou houve erro no upload";
    }
}

echo json_encode($data);
?>
