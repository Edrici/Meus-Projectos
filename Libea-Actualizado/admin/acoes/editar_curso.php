<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data = [];
$data["texto"] = "Ocorreu um erro ao editar o curso";
$data["estado"] = "erro";

// Verificar se todos os campos necessários foram enviados
if(isset($_POST["nome"]) && isset($_POST["sigla"]) && isset($_POST["campo_area"]) && isset($_POST["id"])) {
    try {
        // Sanitização dos dados recebidos
        $id = intval($_POST["id"]);
        $nome = htmlspecialchars(trim($_POST["nome"]));
        $sigla = htmlspecialchars(trim($_POST["sigla"]));
        $campo_area = htmlspecialchars(trim($_POST["campo_area"]));
        $descricao = htmlspecialchars(trim($_POST["descricao"] ?? ""));
        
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
        
        // Validar existência do curso
        $stmt = $conn->prepare("SELECT id FROM curso WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows == 0) {
            $stmt->close();
            $data["texto"] = "Curso não encontrado";
            echo json_encode($data);
            exit;
        }
        $stmt->close();
        
        // Verificar se já existe outro curso com o mesmo nome ou sigla (excluindo o curso atual)
        $stmt = $conn->prepare("SELECT id FROM curso WHERE (nome = ? OR sigla = ?) AND id != ?");
        $stmt->bind_param("ssi", $nome, $sigla, $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if($resultado->num_rows > 0) {
            $data["texto"] = "Já existe outro curso com este nome ou sigla";
            echo json_encode($data);
            exit;
        }
        $stmt->close();

        // Iniciar com os campos base para atualização
        $sql = "UPDATE curso SET nome = ?, sigla = ?, campo_area = ?, descricao = ?";
        $types = "ssss"; // Tipos de dados iniciais
        $params = [$nome, $sigla, $campo_area, $descricao]; // Parâmetros iniciais
        $fotoUploadError = false;

        // Verificar se há imagem para upload
        if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
            $diretorio = "../upload/fotos/cursos/";
            if (!file_exists($diretorio)) {
                mkdir($diretorio, 0777, true);
            }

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
                
                // Adicionar foto à consulta
                $sql .= ", foto = ?";
                $types .= "s";
                $params[] = $foto;
            } else {
                $fotoUploadError = true;
                $data["texto"] = "Aviso: Erro ao fazer upload da imagem. Apenas os outros dados serão atualizados.";
            }
        }

        // Completar a consulta SQL
        $sql .= " WHERE id = ?";
        $types .= "i";
        $params[] = $id;

        // Preparar e executar a consulta
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params); // Usando o spread operator para expansão de array
        $update = $stmt->execute();
        $stmt->close();

        if ($update) {
            // Consultar o curso atualizado
            $stmt = $conn->prepare("SELECT * FROM curso WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $cursoAtualizado = $result->fetch_assoc();
            $stmt->close();

            // Formatar a data para exibição
            if(isset($cursoAtualizado['data_criacao'])) {
                $cursoAtualizado['data_criacao'] = date("d/m/Y", strtotime($cursoAtualizado['data_criacao']));
            }

            if (!$fotoUploadError) {
                $data["texto"] = "Curso atualizado com sucesso";
            }
            $data["estado"] = "ok";
            $data["curso_atualizado"] = $cursoAtualizado;
        } else {
            $data["texto"] = "Erro ao atualizar o curso: " . $conn->error;
        }
    } catch (Exception $e) {
        $data["texto"] = "Erro ao processar a solicitação: " . $e->getMessage();
    }
} else {
    $data["texto"] = "Dados insuficientes para editar o curso. Nome, sigla, área e ID são obrigatórios";
}

echo json_encode($data);
?>