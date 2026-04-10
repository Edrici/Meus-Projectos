<?php
include  "../../autoload.php";
header("Content-Type: application/json"); // Formatação correta para application/json

$data = [];
$data["texto"] = "Ocorreu um erro ao editar a sala";
$data["estado"] = "erro";

// Verificar se todos os campos necessários foram enviados
if(isset($_POST["referencia"]) && isset($_POST["capacidade"]) && isset($_POST["id"])) {
    // Sanitização dos dados recebidos
    $referencia = htmlspecialchars(trim($_POST["referencia"]));
    $capacidade = intval($_POST["capacidade"]);
    $id = intval($_POST["id"]);
    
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
    
    // Verificar se a sala existe
    $stmt = $conn->prepare("SELECT id FROM sala WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if($resultado->num_rows == 0) {
        $data["texto"] = "Sala não encontrada";
        echo json_encode($data);
        exit;
    }
    
    // Verificar se já existe outra sala com a mesma referência (excluindo a sala atual)
    $stmt = $conn->prepare("SELECT id FROM sala WHERE referencia = ? AND id != ?");
    $stmt->bind_param("si", $referencia, $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if($resultado->num_rows > 0) {
        $data["texto"] = "Já existe outra sala com esta referência";
        echo json_encode($data);
        exit;
    }
    
    // Atualizar os dados da sala
    $stmt = $conn->prepare("UPDATE sala SET referencia = ?, capacidade = ? WHERE id = ?");
    $stmt->bind_param("sii", $referencia, $capacidade, $id);
    $update = $stmt->execute();
    $stmt->close();
    
    if ($update) {
        // Consulta a sala atualizada
        $stmt = $conn->prepare("SELECT * FROM sala WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $salaAtualizado = $result->fetch_assoc();
        $stmt->close();

        // Formatar a data para exibição
        $salaAtualizado['data_criacao'] = date("d/m/Y", strtotime($salaAtualizado['data_criacao']));

        $data["texto"] = "Sala atualizada com sucesso";
        $data["estado"] = "ok";

        // Adiciona informações sobre a sala editada ao JSON
        $data["sala_atualizado"] = $salaAtualizado;
    } else {
        $data["texto"] = "Erro ao atualizar sala: " . $conn->error;
    }
} else {
    $data["texto"] = "Dados insuficientes para editar a sala";
}

echo json_encode($data);
?>