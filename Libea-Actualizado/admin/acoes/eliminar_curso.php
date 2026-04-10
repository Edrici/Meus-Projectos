<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data = [];
$data["texto"] = "Ocorreu um erro ao eliminar o curso";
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
        
        // Verificar se o curso existe
        $stmt = $conn->prepare("SELECT id FROM curso WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if($resultado->num_rows == 0) {
            $data["texto"] = "Curso não encontrado";
            echo json_encode($data);
            exit;
        }
        $stmt->close();
        
        // Verificar se o curso está sendo usado por alguma turma
        $stmt = $conn->prepare("SELECT id FROM turma WHERE curso_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if($resultado->num_rows > 0) {
            $data["texto"] = "Este curso não pode ser eliminado porque está sendo utilizado por uma ou mais turmas";
            echo json_encode($data);
            exit;
        }
        $stmt->close();
        
        // Eliminar o curso
        $stmt = $conn->prepare("DELETE FROM curso WHERE id = ?");
        $stmt->bind_param("i", $id);
        $eliminar = $stmt->execute();
        $linhasAfetadas = $stmt->affected_rows;
        $stmt->close();

        if($eliminar && $linhasAfetadas > 0) {
            $data["texto"] = "Curso eliminado com sucesso";
            $data["estado"] = "ok";
            $data["id"] = $id;
        } else {
            $data["texto"] = "Erro ao eliminar o curso: " . $conn->error;
        }
    } catch (Exception $e) {
        $data["texto"] = "Erro ao processar a solicitação: " . $e->getMessage();
    }
} else {
    $data["texto"] = "ID do curso não fornecido";
}

echo json_encode($data);
?>