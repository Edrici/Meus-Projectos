<?php
header("Content-Type: application/json");
include  "../../autoload.php";

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

// aceitar upload via FormData (file em $_FILES) ou imagem em POST
if(isset($_POST["id"])) {
    $id = (int) $_POST["id"];

    $conn = buscaConexao();

    // ler titulo e categoria do form (pode ser vazio)
    $titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
    $categoria = isset($_POST['categoria']) ? trim($_POST['categoria']) : '';

    // se veio ficheiro
    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] === 0) {
        $diretorio = "../uploads/fotos/projectos/";
        if (!file_exists($diretorio)) {
            mkdir($diretorio, 0777, true);
        }
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . '.' . $ext;
        if(move_uploaded_file($_FILES['imagem']['tmp_name'], $diretorio . $novo_nome)) {
            $imagem = 'uploads/fotos/projectos/' . $novo_nome;
            $stmt = $conn->prepare("UPDATE projecto SET imagem = ?, titulo = ?, categoria = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('sssi', $imagem, $titulo, $categoria, $id);
                $update = $stmt->execute();
                if ($update) {
                    // retornar projecto atualizado
                    $s = $conn->prepare("SELECT id, imagem, titulo, categoria, data_publicacao, usuario_id FROM projecto WHERE id = ? LIMIT 1");
                    if ($s) {
                        $s->bind_param('i', $id);
                        $s->execute();
                        $res = $s->get_result();
                        $projecto = $res->fetch_assoc();
                        $s->close();
                        $data['projecto_atualizado'] = $projecto;
                        $data['texto'] = null;
                        $data['estado'] = 'ok';
                    }
                } else {
                    $data['texto'] = 'Erro ao actualizar: ' . $stmt->error;
                    error_log('[editar_projecto] execute error: ' . $stmt->error);
                }
                $stmt->close();
            } else {
                $data['texto'] = 'Erro prepare: ' . $conn->error;
                error_log('[editar_projecto] prepare error: ' . $conn->error);
            }
        } else {
            $data['texto'] = 'Erro ao mover ficheiro.';
        }
    } elseif (isset($_POST['imagem'])) {
        // caso imagem venha como string
        $imagem = $_POST['imagem'];
        $stmt = $conn->prepare("UPDATE projecto SET imagem = ?, titulo = ?, categoria = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('sssi', $imagem, $titulo, $categoria, $id);
            $update = $stmt->execute();
            if ($update) {
                // retornar projecto atualizado
                $s = $conn->prepare("SELECT id, imagem, titulo, categoria, data_publicacao, usuario_id FROM projecto WHERE id = ? LIMIT 1");
                if ($s) {
                    $s->bind_param('i', $id);
                    $s->execute();
                    $res = $s->get_result();
                    $projecto = $res->fetch_assoc();
                    $s->close();
                    $data['projecto_atualizado'] = $projecto;
                    $data['texto'] = null;
                    $data['estado'] = 'ok';
                }
            } else {
                $data['texto'] = 'Erro ao actualizar: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
}

echo json_encode($data);


?>