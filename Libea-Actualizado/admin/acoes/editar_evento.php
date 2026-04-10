<?php /*
include  "../../autoload.php";
header("Content-Type: json");


$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["titulo"])) {

    $titulo = mysqli_real_escape_string(buscaConexao(),$_POST["titulo"]);
    $descricao  = mysqli_real_escape_string(buscaConexao(),$_POST["descricao"]);
    $foto = mysqli_real_escape_string(buscaConexao(),$_POST["foto"]);
    $area = mysqli_real_escape_string(buscaConexao(),$_POST["area"]);
    $hora_inicio = mysqli_real_escape_string(buscaConexao(),$_POST["hora_inicio"]);
    $hora_termino = mysqli_real_escape_string(buscaConexao(),$_POST["hora_termino"]);
    $dat = mysqli_real_escape_string(buscaConexao(),$_POST["dat"]);
    $data_criacao = date("Y-m-d H:i:s");
    $data_alteracao = date("Y-m-d H:i:s");
    $usuario_id = mysqli_real_escape_string(buscaConexao(),$_COOKIE["uid"]);
    $id = mysqli_real_escape_string(buscaConexao(),$_POST["id"]);

    $update = mysqli_query(buscaConexao(), "update evento set titulo = '$titulo', descricao = '$descricao', foto = '$foto', $local = 'area', $hora_inicio = 'hora_inicio', $hora_termino = 'hora_termino', $dat = 'dat, $data_criacao = 'data_criacao', $data_alteracao = 'data_alteracao'  where id = '$id'") or die(mysqli_error(buscaConexao()));

    // Verificar se há uma nova foto
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $diretorio = "../upload/fotos/eventos/";
        if (!file_exists($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        $extensao = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;
        
        if(move_uploaded_file($_FILES["foto"]["tmp_name"], $diretorio . $novo_nome)) {
            $foto = "upload/fotos/eventos/" . $novo_nome;
            
            // Adicionar a foto ao SQL de atualização
            $sql .= ", foto = '$foto'";
        } else {
            $data["texto"] = "Erro ao fazer upload da imagem";
            echo json_encode($data);
            exit;
        }
    }

    if ($update) {
        // Consulta o banco de dados para obter os detalhes completos da categoria editada
        $queryEventoAtualizado = mysqli_query(buscaConexao(), "SELECT * FROM evento WHERE id = $id");
        $EventoAtualizado = mysqli_fetch_assoc($queryEventoAtualizado);

        $data["texto"] = null;
        $data["estado"] = "ok";

        // Adiciona informações sobre a categoria editada ao JSON
        $data["Evento_atualizado"] = $EventoAtualizado;
    }


}

echo json_encode($data);
*/?>


<?php 
include "../../autoload.php";
header("Content-Type: application/json"); // Corrigido o Content-Type

$data = [
    "texto" => "Ocorreu um erro",
    "estado" => "erro"
];

if (isset($_POST["titulo"], $_POST["descricao"], $_POST["local"], $_POST["hora_inicio"], $_POST["hora_termino"], $_POST["data"], $_COOKIE["uid"])) {
    $conn = buscaConexao();

    // Obter dados do formulário
    $titulo = $_POST["titulo"];
    $id = $_POST["id"];
    $descricao = $_POST["descricao"];
    $local = $_POST["local"];
    $hora_inicio = $_POST["hora_inicio"];
    $hora_termino = $_POST["hora_termino"];
    $date = $_POST["data"];
    $usuario_id = $_COOKIE["uid"];

    $data_criacao = date("Y-m-d H:i:s");
    $data_alteracao = $data_criacao;

    // Iniciar a construção da consulta SQL
    $sql = "UPDATE evento SET titulo = ?, descricao = ?, local = ?, hora_inicio = ?, hora_termino = ?, data = ?, data_criacao = ?, data_alteracao = ?";
    $types = "ssssssss"; // Tipos de dados iniciais
    $params = [$titulo, $descricao, $local, $hora_inicio, $hora_termino, $date, $data_criacao, $data_alteracao]; // Parâmetros iniciais

    // Verificar se há imagem para upload
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $diretorio = "../upload/fotos/eventos/";
        if (!file_exists($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        $extensao = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $diretorio . $novo_nome)) {
            $foto = "upload/fotos/eventos/" . $novo_nome;
            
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

    if ($update) {
        // Consultar o evento atualizado
        $stmt = $conn->prepare("SELECT * FROM evento WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $eventoAtualizado = $result->fetch_assoc();
        $stmt->close();

        $data["texto"] = null;
        $data["estado"] = "ok";
        $data["evento_atualizado"] = $eventoAtualizado;
    } else {
        $data["texto"] = "Erro ao atualizar o evento: " . $conn->error;
    }
} else {
    $data["texto"] = "Dados incompletos ou cookie 'usuario_id' não definido";
}

echo json_encode($data);
