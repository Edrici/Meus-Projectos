<?php
include "../../autoload.php";
header("Content-Type: application/json");

$data = [];
$data["texto"] = "Ocorreu um erro ao editar a notícia";
$data["estado"] = "erro";

// Verificar se todos os campos necessários foram enviados
if(isset($_POST["titulo"]) && isset($_POST["descricao"]) && isset($_POST["id"])) {
    try {
        // Sanitização dos dados recebidos
        $titulo = htmlspecialchars(trim($_POST["titulo"]));
        $descricao = htmlspecialchars(trim($_POST["descricao"]));
        $id = intval($_POST["id"]);
        $usuario_id = isset($_COOKIE["uid"]) ? intval($_COOKIE["uid"]) : null;
        
        // Validações básicas
        if(empty($titulo)) {
            $data["texto"] = "O título da notícia não pode estar vazio";
            echo json_encode($data);
            exit;
        }
        
        if(empty($descricao)) {
            $data["texto"] = "A descrição da notícia não pode estar vazia";
            echo json_encode($data);
            exit;
        }
        
        if(empty($usuario_id)) {
            $data["texto"] = "Não foi possível identificar o usuário. Por favor, faça login novamente";
            echo json_encode($data);
            exit;
        }
        
        // Conexão com o banco de dados
        $conn = buscaConexao();
        
        // Verificar se a notícia existe
        $stmt = $conn->prepare("SELECT id FROM noticia WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if($resultado->num_rows == 0) {
            $data["texto"] = "Notícia não encontrada";
            echo json_encode($data);
            exit;
        }
        $stmt->close();
        
        // Iniciar a construção da consulta SQL básica
        $sql = "UPDATE noticia SET titulo = ?, descricao = ?";
        $types = "ss"; // Tipos de dados iniciais: string, string
        $params = [$titulo, $descricao]; // Parâmetros iniciais

        // Verificar se há imagem para upload
        if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
            $diretorio = "../upload/fotos/noticias/";
            if(!file_exists($diretorio)) {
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
                $foto = "upload/fotos/noticias/" . $novo_nome;
                
                // Adicionar foto à consulta
                $sql .= ", foto = ?";
                $types .= "s";
                $params[] = $foto;
            } else {
                $data["texto"] = "Erro ao fazer upload da imagem";
                echo json_encode($data);
                exit;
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

        if($update) {
            // Consultar a notícia atualizada com informações do usuário
            $stmt = $conn->prepare("SELECT n.*, u.nome as usuario_nome FROM noticia n LEFT JOIN usuario u ON n.usuario_id = u.id WHERE n.id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $noticiaAtualizada = $result->fetch_assoc();
            $stmt->close();
            
            // Formatar a data para exibição
            if(isset($noticiaAtualizada['data_criacao'])) {
                $noticiaAtualizada['data_criacao'] = date("d/m/Y", strtotime($noticiaAtualizada['data_criacao']));
            }

            $data["texto"] = "Notícia atualizada com sucesso";
            $data["estado"] = "ok";
            $data["noticia_atualizada"] = $noticiaAtualizada;
        } else {
            $data["texto"] = "Erro ao atualizar a notícia: " . $conn->error;
        }
    } catch (Exception $e) {
        $data["texto"] = "Erro ao processar a solicitação: " . $e->getMessage();
    }
} else {
    $data["texto"] = "Dados insuficientes para editar a notícia. Título, descrição e ID são obrigatórios";
}

echo json_encode($data);

