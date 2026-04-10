<?php
include  "../../autoload.php";
header("Content-Type: application/json"); // Formatação correta para application/json

$data = [];
$data["texto"] = "Ocorreu um erro ao adicionar a sala";
$data["estado"] = "erro";

// Verificar se todos os campos necessários foram enviados
if(isset($_POST["referencia"]) && isset($_POST["capacidade"])) {
    // Sanitização dos dados recebidos
    $referencia = htmlspecialchars(trim($_POST["referencia"]));
    $capacidade = intval($_POST["capacidade"]);
    
    // Validações básicas
    if(empty($referencia)) {
        $data["texto"] = "A referência da sala não pode estar vazia";
        echo json_encode($data);
        exit;
    }
    
    if($capacidade <= 0) {
        $data["texto"] = "A capacidade da sala deve ser maior que zero";
        echo json_encode($data);
        exit;
    }
    
    // Conexão com o banco de dados
    $conn = buscaConexao();
    
    // Verificar se já existe uma sala com a mesma referência
    $stmt = $conn->prepare("SELECT id FROM sala WHERE referencia = ?");
    $stmt->bind_param("s", $referencia);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if($resultado->num_rows > 0) {
        $data["texto"] = "Já existe uma sala com esta referência";
        echo json_encode($data);
        exit;
    }
    
    // Inserir a nova sala
    $stmt = $conn->prepare("INSERT INTO sala (referencia, capacidade) VALUES (?, ?)");
    $stmt->bind_param("si", $referencia, $capacidade);
    $insere = $stmt->execute();
    $novoSalaID = $conn->insert_id;
    $stmt->close();

    if ($insere) {
        // Consulta a sala recém-criada para retornar todos os dados atualizados
        $stmt = $conn->prepare("SELECT * FROM sala WHERE id = ?");
        $stmt->bind_param("i", $novoSalaID);
        $stmt->execute();
        $result = $stmt->get_result();
        $novoSala = $result->fetch_assoc();
        $stmt->close();

        // Formatar a data para exibição
        $novoSala['data_criacao'] = date("d/m/Y", strtotime($novoSala['data_criacao']));

        $data["texto"] = "Sala adicionada com sucesso";
        $data["estado"] = "ok";
        $data["novo_sala"] = $novoSala;
    } else {
        $data["texto"] = "Erro ao adicionar sala: " . $conn->error;
    }
} else {
    $data["texto"] = "Dados insuficientes para adicionar sala";
}

echo json_encode($data);
?>
