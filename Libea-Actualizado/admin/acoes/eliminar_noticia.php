<?php
include  "../../autoload.php";
header("Content-Type: application/json"); // Formatação correta para application/json

$data = [];
$data["texto"] = "Ocorreu um erro ao eliminar a notícia";
$data["estado"] = "erro";

if(isset($_POST["id"])) {
    try {
        // Sanitização dos dados recebidos
        $id = intval($_POST["id"]);
        
        // Conexão com o banco de dados
        $conn = buscaConexao();
        if (!$conn) {
            throw new Exception("Falha na conexão com o banco de dados");
        }
        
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
        
        // Eliminar a notícia
        $stmt = $conn->prepare("DELETE FROM noticia WHERE id = ?");
        $stmt->bind_param("i", $id);
        $eliminar = $stmt->execute();
        $linhasAfetadas = $stmt->affected_rows;
        $stmt->close();

        if($eliminar && $linhasAfetadas > 0) {
            $data["texto"] = "Notícia eliminada com sucesso";
            $data["estado"] = "ok";
            $data["id"] = $id;
        } else {
            $data["texto"] = "Erro ao eliminar a notícia: " . $conn->error;
        }
    } catch (Exception $e) {
        $data["texto"] = "Erro ao processar a solicitação: " . $e->getMessage();
    }
} else {
    $data["texto"] = "ID da notícia não fornecido";
}

echo json_encode($data);
?>