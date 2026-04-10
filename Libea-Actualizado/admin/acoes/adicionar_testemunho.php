<?php
include  "../../autoload.php";
header("Content-Type: json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["nome_autor"])) {
    $nome_autor = $_POST["nome_autor"];
    $descricao = $_POST["descricao"];
    $cargo = $_POST["cargo"];
    $usuario_id = $_COOKIE["uid"] ?? null;
    
    //verificar e criar diretório se não existir
    $diretorio = "../upload/fotos/testemunho/";
    if (!file_exists($diretorio)) {
        mkdir($diretorio, 0777, true);
    }
    
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $extensao = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;
        
        if(move_uploaded_file($_FILES["foto"]["tmp_name"], $diretorio . $novo_nome)) {
            $foto = "upload/fotos/testemunho/" . $novo_nome;
            
            $conn = buscaConexao();
            $stmt = $conn->prepare("INSERT INTO testemunho (nome_autor, cargo, descricao, foto, usuario_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $nome_autor, $cargo, $descricao, $foto, $usuario_id);
            $insere = $stmt->execute();
            $novoTestemunhoID = $conn->insert_id;
            $stmt->close();

            if ($insere) {
                // Consulta o testemunho recém-criado
                $stmt = $conn->prepare("SELECT * FROM testemunho WHERE id = ?");
                $stmt->bind_param("i", $novoTestemunhoID);
                $stmt->execute();
                $result = $stmt->get_result();
                $novoTestemunho = $result->fetch_assoc();
                $stmt->close();

                $data["texto"] = null;
                $data["estado"] = "ok";
                $data["novo_testemunho"] = $novoTestemunho;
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
