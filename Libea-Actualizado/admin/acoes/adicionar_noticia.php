<?php
include  "../../autoload.php";
header("Content-Type: application/json"); // Correção para application/json

$data = [];
$data["texto"] = "Ocorreu um erro ao adicionar a notícia";
$data["estado"] = "erro";

// Verificar se todos os campos necessários foram enviados
if(isset($_POST["titulo"]) && isset($_POST["descricao"])) {
    try {
        // Sanitização dos dados recebidos
        $titulo = htmlspecialchars(trim($_POST["titulo"]));
        $descricao = htmlspecialchars(trim($_POST["descricao"]));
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
        
        // Verificar e criar diretório se não existir
        $diretorio = "../upload/fotos/noticias/";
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
                $foto = "upload/fotos/noticias/" . $novo_nome;
                
                // Inserir a notícia com foto
                $stmt = $conn->prepare("INSERT INTO noticia (titulo, foto, descricao, usuario_id) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $titulo, $foto, $descricao, $usuario_id);
                $insere = $stmt->execute();
                $novaNoticiaID = $conn->insert_id;
                $stmt->close();
                
                if ($insere) {
                    // Consultar a notícia recém-criada
                    $stmt = $conn->prepare("SELECT n.*, u.nome as usuario_nome FROM noticia n LEFT JOIN usuario u ON n.usuario_id = u.id WHERE n.id = ?");
                    $stmt->bind_param("i", $novaNoticiaID);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $novaNoticia = $result->fetch_assoc();
                    $stmt->close();
                    
                    // Formatar a data para exibição
                    if(isset($novaNoticia['data_criacao'])) {
                        $novaNoticia['data_criacao'] = date("d/m/Y", strtotime($novaNoticia['data_criacao']));
                    }
                    
                    $data["texto"] = "Notícia adicionada com sucesso";
                    $data["estado"] = "ok";
                    $data["nova_noticia"] = $novaNoticia;
                } else {
                    $data["texto"] = "Erro ao inserir a notícia: " . $conn->error;
                }
            } else {
                $data["texto"] = "Erro ao fazer upload da imagem";
            }
        } else {
            $data["texto"] = "Nenhuma imagem foi enviada ou houve erro no upload. A imagem é obrigatória para criar uma notícia";
        }
    } catch (Exception $e) {
        $data["texto"] = "Erro ao processar a solicitação: " . $e->getMessage();
    }
} else {
    $data["texto"] = "Dados insuficientes para adicionar a notícia. Título e descrição são obrigatórios";
}

echo json_encode($data);
?>
