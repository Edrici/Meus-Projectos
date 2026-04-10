<?php
include  "../../autoload.php";
header("Content-Type: application/json");

// Inicialização da resposta
$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["sigla"])) {
    $sigla = htmlspecialchars(trim($_POST["sigla"]));
    $turno = htmlspecialchars(trim($_POST["turno"]));
    $curso_id = intval($_POST["curso_id"]);
    $sala_id = intval($_POST["sala_id"]);
    $id = intval($_POST["id"]);

    // Verificação dos dados recebidos para debug
    $debug = [
        'sigla' => $sigla,
        'turno' => $turno,
        'curso_id' => $curso_id,
        'sala_id' => $sala_id,
        'id' => $id
    ];
    $data["debug"] = $debug;
    
    // Verificações de validação
    if(empty($sigla)) {
        $data["texto"] = "O campo sigla é obrigatório";
        echo json_encode($data);
        exit;
    }
    
    if(empty($turno)) {
        $data["texto"] = "O campo turno é obrigatório";
        echo json_encode($data);
        exit;
    }
    
    if(empty($curso_id)) {
        $data["texto"] = "O campo curso é obrigatório";
        echo json_encode($data);
        exit;
    }
    
    if(empty($sala_id)) {
        $data["texto"] = "O campo sala é obrigatório";
        echo json_encode($data);
        exit;
    }
    
    try {
        $conn = buscaConexao();
        
        // Verificar se a turma existe
        $stmt = $conn->prepare("SELECT id FROM turma WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $data["texto"] = "Turma não encontrada";
            echo json_encode($data);
            exit;
        }
        $stmt->close();
        
        // Atualiza os dados da turma
        $stmt = $conn->prepare("UPDATE turma SET sigla = ?, turno = ?, curso_id = ?, sala_id = ? WHERE id = ?");
        $stmt->bind_param("ssiii", $sigla, $turno, $curso_id, $sala_id, $id);
        $update = $stmt->execute();
        $stmt->close();
        
        if ($update) {
            // Consulta a turma atualizada
            $stmt = $conn->prepare("SELECT t.*, c.nome as curso_nome, s.referencia as sala_nome 
                                  FROM turma t 
                                  LEFT JOIN curso c ON t.curso_id = c.id 
                                  LEFT JOIN sala s ON t.sala_id = s.id 
                                  WHERE t.id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $turmaAtualizado = $result->fetch_assoc();
            $stmt->close();

            $data["texto"] = "Turma atualizada com sucesso";
            $data["estado"] = "ok";

            // Adiciona informações sobre a turma editada ao JSON
            $data["turma_atualizado"] = $turmaAtualizado;
        } else {
            $data["texto"] = "Erro ao atualizar turma: " . $conn->error;
        }
        
        $conn->close();
    } catch (Exception $e) {
        $data["texto"] = "Erro: " . $e->getMessage();
    }
} else {
    $data["texto"] = "Dados incompletos para edição";
    $data["post_data"] = $_POST;
}

echo json_encode($data);
?>