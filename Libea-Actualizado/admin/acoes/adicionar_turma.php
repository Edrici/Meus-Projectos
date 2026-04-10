<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["sigla"])) {
    $sigla = htmlspecialchars(trim($_POST["sigla"]));
    $turno = htmlspecialchars(trim($_POST["turno"]));
    $curso_id = intval($_POST["curso_id"]);
    $sala_id = intval($_POST["sala_id"]);

    $conn = buscaConexao();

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
    
    // Verificar se já existe uma turma com a mesma sigla
    $stmt = $conn->prepare("SELECT id FROM turma WHERE sigla = ?");
    $stmt->bind_param("s", $sigla);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data["texto"] = "Já existe uma turma com esta sigla";
        echo json_encode($data);
        exit;
    }
    $stmt->close();
    
    // INSERIR TURMA
    $stmt = $conn->prepare("INSERT INTO turma (sigla, turno, curso_id, sala_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $sigla, $turno, $curso_id, $sala_id);
    $insere = $stmt->execute();
    $novoTurmaID = $conn->insert_id;
    $stmt->close();
    
    if ($insere) {
        // Consulta a turma recém-criada
        $stmt = $conn->prepare("SELECT t.*, c.nome as curso_nome, s.referencia as sala_nome 
                               FROM turma t 
                               LEFT JOIN curso c ON t.curso_id = c.id 
                               LEFT JOIN sala s ON t.sala_id = s.id 
                               WHERE t.id = ?");
        $stmt->bind_param("i", $novoTurmaID);
        $stmt->execute();
        $result = $stmt->get_result();
        $novoTurma = $result->fetch_assoc();
        $stmt->close();
        
        $data["texto"] = "Turma adicionada com sucesso";
        $data["estado"] = "ok";
        $data["novo_turma"] = $novoTurma;
    } else {
        $data["texto"] = "Erro ao adicionar turma: " . $conn->error;
    }
    
    $conn->close();
}

// Retorna a resposta em formato JSON
echo json_encode($data);
?>
