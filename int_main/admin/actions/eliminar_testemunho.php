<?php
ob_start();

include  "../../autoload.php";
header("Content-Type: application/json");

$data = [
    "texto" => "Ocorreu um erro",
    "estado" => "erro"
];

// Apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $data['texto'] = 'Método inválido';
    echo json_encode($data);
    exit;
}

if (!isset($_POST['id'])) {
    $data['texto'] = 'ID não fornecido';
    echo json_encode($data);
    exit;
}

$id = (int) $_POST['id'];

error_log("[eliminar_testemunho] Pedido de eliminação recebido para id: $id");

$conn = buscaConexao();
if (!$conn) {
    $data['texto'] = 'Erro na conexão com a base de dados';
    error_log("[eliminar_testemunho] Erro de conexão: " . mysqli_connect_error());
    echo json_encode($data);
    exit;
}

$stmt = $conn->prepare("DELETE FROM testemunho WHERE id = ?");
if (!$stmt) {
    $data['texto'] = 'Erro ao preparar a query';
    error_log("[eliminar_testemunho] Erro prepare: " . $conn->error);
    echo json_encode($data);
    exit;
}

$stmt->bind_param("i", $id);
$eliminar = $stmt->execute();

if ($eliminar === false) {
    $data['texto'] = 'Erro ao executar a query';
    error_log("[eliminar_testemunho] Erro execute: " . $stmt->error);
    $stmt->close();
    echo json_encode($data);
    exit;
}

$affected = $stmt->affected_rows;
$stmt->close();

if ($affected > 0) {
    $data['texto'] = null;
    $data['estado'] = 'ok';
    $data['id'] = $id;
    error_log("[eliminar_testemunho] Registo eliminado: $id");
    // Também grava um log de aplicação para facilitar a inspeção
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/testemunho.log';
    $entry = date('Y-m-d H:i:s') . "\t[SUCCESS]\tRemovido testemunho id=$id\n";
    @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
} else {
    $data['texto'] = 'Nenhum registo encontrado para esse ID';
    error_log("[eliminar_testemunho] Nenhum registo eliminado para id: $id");
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/testemunho.log';
    $entry = date('Y-m-d H:i:s') . "\t[WARN]\tNenhum registo eliminado para id=$id\n";
    @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

echo json_encode($data);
?>