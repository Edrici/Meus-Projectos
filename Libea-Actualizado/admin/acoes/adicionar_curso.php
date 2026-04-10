<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data = [];
$data["texto"] = "Ocorreu um erro ao adicionar o curso";
$data["estado"] = "erro";

// Verificar se todos os campos necessários foram enviados
if(isset($_POST["nome"]) && isset($_POST["sigla"]) && isset($_POST["campo_area"])) {
    // Sanitização dos dados recebidos
    $nome = htmlspecialchars(trim($_POST["nome"]));
    $sigla = htmlspecialchars(trim($_POST["sigla"]));
    $campo_area = htmlspecialchars(trim($_POST["campo_area"]));
    $descricao = htmlspecialchars(trim($_POST["descricao"] ?? ""));
    $foto = null;
    
    // Validações básicas
    if(empty($nome)) {
        $data["texto"] = "O nome do curso não pode estar vazio";
        echo json_encode($data);
        exit;
    }
    
    if(empty($sigla)) {
        $data["texto"] = "A sigla do curso não pode estar vazia";
        echo json_encode($data);
        exit;
    }
    
    if(empty($campo_area)) {
        $data["texto"] = "O campo de área não pode estar vazio";
        echo json_encode($data);
        exit;
    }
    
    // Conexão com o banco de dados
    $conn = buscaConexao();
    
    // Verificar se já existe um curso com o mesmo nome ou sigla
    $stmt = $conn->prepare("SELECT id FROM curso WHERE nome = ? OR sigla = ?");
    $stmt->bind_param("ss", $nome, $sigla);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if($resultado->num_rows > 0) {
        $data["texto"] = "Já existe um curso com este nome ou sigla";
        echo json_encode($data);
        exit;
    }
    
    // Verificar e criar diretório se não existir
    $diretorio = "../upload/fotos/cursos/";
    if (!file_exists($diretorio)) {
        mkdir($diretorio, 0777, true);
    }
   
    // Verificar se foi enviada uma foto
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $extensao = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $extensoes_permitidas = array("jpg", "jpeg", "png", "gif");
        
        // Validar extensão do arquivo
        if(!in_array(strtolower($extensao), $extensoes_permitidas)) {
            $data["texto"] = "Tipo de arquivo não permitido. Use apenas JPG, JPEG, PNG ou GIF";
            echo json_encode($data);
            exit;
        }
        
        // Validar tamanho do arquivo (máximo 5MB)
        if($_FILES["foto"]["size"] > 5 * 1024 * 1024) {
            $data["texto"] = "Arquivo muito grande. O tamanho máximo permitido é 5MB";
            echo json_encode($data);
            exit;
        }
        
        $novo_nome = uniqid() . "." . $extensao;
        
        if(move_uploaded_file($_FILES["foto"]["tmp_name"], $diretorio . $novo_nome)) {
            $foto = "upload/fotos/cursos/" . $novo_nome;
        } else {
            $data["texto"] = "Erro ao fazer upload da imagem, mas vamos continuar com o cadastro do curso";
            // Continuamos com o cadastro mesmo sem a foto
        }
    }
    
    // Inserir o curso na base de dados com ou sem foto
    try {
        if ($foto) {
            $stmt = $conn->prepare("INSERT INTO curso (nome, sigla, foto, campo_area, descricao) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nome, $sigla, $foto, $campo_area, $descricao);
        } else {
            $stmt = $conn->prepare("INSERT INTO curso (nome, sigla, campo_area, descricao) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nome, $sigla, $campo_area, $descricao);
        }
        
        $insere = $stmt->execute();
        $novoCursoID = $conn->insert_id;
        $stmt->close();

        if ($insere) {
            // Consulta o curso recém-criado
            $stmt = $conn->prepare("SELECT * FROM curso WHERE id = ?");
            $stmt->bind_param("i", $novoCursoID);
            $stmt->execute();
            $result = $stmt->get_result();
            $novoCurso = $result->fetch_assoc();
            $stmt->close();

            // Formatar a data para exibição
            if(isset($novoCurso['data_criacao'])) {
                $novoCurso['data_criacao'] = date("d/m/Y", strtotime($novoCurso['data_criacao']));
            }

            $data["texto"] = "Curso adicionado com sucesso";
            $data["estado"] = "ok";
            $data["novo_curso"] = $novoCurso;
        } else {
            $data["texto"] = "Erro ao inserir o curso: " . $conn->error;
        }
    } catch (Exception $e) {
        $data["texto"] = "Erro ao processar a solicitação: " . $e->getMessage();
    }
} else {
    $data["texto"] = "Dados insuficientes para adicionar curso. Nome, sigla e área são obrigatórios";
}

echo json_encode($data);
