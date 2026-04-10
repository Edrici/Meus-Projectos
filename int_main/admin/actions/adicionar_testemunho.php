<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["nome"], $_POST["funcao"], $_POST["descricao"])) {
    
    $nome = trim($_POST["nome"]);
    $funcao = trim($_POST["funcao"]);
    $descricao = trim($_POST["descricao"]);
    
    $usuario = utils::buscaUsuarioLogado();

    if (!$usuario || empty($usuario['id'])) {
        $data["texto"] = "Usuário inválido ou não autenticado.";
        echo json_encode($data);
        exit;
    }

    $usuario_id = (int) $usuario['id'];

    $conn = buscaConexao();


    //verificar e criar diretório se não existir
    $diretorio = "../uploads/fotos/testemunhos/";
    if (!file_exists($diretorio)) {
        mkdir($diretorio, 0755, true);
    }

    // Verifica se o arquivo de foto foi enviado correctamente
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($extensao, $permitidas)) {
            $data["texto"] = "Tipo de arquivo não permitido. Apenas JPG, JPEG, PNG e GIF são aceitos.";
            echo json_encode($data);
            exit;
        }

        $novo_nome = uniqid() . "." . $extensao;

        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $diretorio . $novo_nome)) {
            $data["texto"] = "Erro ao fazer upload da imagem.";
            echo json_encode($data);
            exit;
        }

        $foto = "uploads/fotos/testemunhos/" . $novo_nome;

} else {
    $foto = null;
}

// Inserção do testemunho no banco
    $stmt = $conn->prepare("INSERT INTO testemunho (nome, funcao, descricao, foto, usuario_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $nome, $funcao, $descricao, $foto, $usuario_id);
    $insere = $stmt->execute();
    $novoTestemunhoID = $conn->insert_id;
    $stmt->close();

        if ($insere) {
            // Busca o testemunho recém-criado
            $stmt = $conn->prepare("SELECT * FROM testemunho WHERE id = ?");
            $stmt->bind_param("i", $novoTestemunhoID);
            $stmt->execute();
            $result = $stmt->get_result();
            $novoTestemunho = $result->fetch_assoc();
            $stmt->close();

            $data["texto"] = null;
            $data["estado"] = "ok";
            $data["novo_testemunho"] = $novoTestemunho;

        } else {
            $data["texto"] = "Erro ao inserir testemunho no banco de dados.";
        }

} else {
    $data["texto"] = "Campos obrigatórios não foram preenchidos.";
}

// Retorna o JSON
echo json_encode($data);

?>
