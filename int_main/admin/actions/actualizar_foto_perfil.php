<?php
session_start();
require_once '../../autoload.php';

header('Content-Type: application/json');

$conn = buscaConexao();

$usuario_id = $_SESSION['user_id'] ?? null;

if (!$usuario_id) {
    echo json_encode([
        'estado' => 'erro',
        'texto' => 'Sessão inválida.'
    ]);
    exit;
}

if (!isset($_FILES['foto'])) {
    echo json_encode([
        'estado' => 'erro',
        'texto' => 'Nenhuma imagem enviada.'
    ]);
    exit;
}

$foto = $_FILES['foto'];

/* VALIDAÇÕES */
$maxSize = 2 * 1024 * 1024;
if ($foto['size'] > $maxSize) {
    echo json_encode([
        'estado' => 'erro',
        'texto' => 'A imagem deve ter no máximo 2MB.'
    ]);
    exit;
}

$extPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
$ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $extPermitidas)) {
    echo json_encode([
        'estado' => 'erro',
        'texto' => 'Formato de imagem não permitido.'
    ]);
    exit;
}

/* CAMINHOS CORRETOS */
$basePath = dirname(__DIR__, 2); // volta para /int_main
$uploadDir = $basePath . '/uploads/perfil/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$nomeArquivo = 'perfil_' . $usuario_id . '_' . time() . '.' . $ext;
$caminhoFisico = $uploadDir . $nomeArquivo;
$caminhoBD = 'uploads/perfil/' . $nomeArquivo;

/* MOVE O FICHEIRO */
if (!move_uploaded_file($foto['tmp_name'], $caminhoFisico)) {
    echo json_encode([
        'estado' => 'erro',
        'texto' => 'Erro ao salvar a imagem.'
    ]);
    exit;
}

/* BD */
$sqlCheck = "SELECT id, foto FROM perfil WHERE usuario_id = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("i", $usuario_id);
$stmtCheck->execute();
$result = $stmtCheck->get_result();

if ($result->num_rows > 0) {

    $perfil = $result->fetch_assoc();

    if (!empty($perfil['foto'])) {
        $fotoAntiga = $basePath . '/' . $perfil['foto'];
        if (file_exists($fotoAntiga)) {
            unlink($fotoAntiga);
        }
    }

    $sql = "UPDATE perfil SET foto = ?, actualizado_em = NOW() WHERE usuario_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $caminhoBD, $usuario_id);

} else {

    $sql = "INSERT INTO perfil (usuario_id, foto, actualizado_em) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $usuario_id, $caminhoBD);
}

$stmt->execute();

echo json_encode([
    'estado' => 'ok',
    'foto' => $caminhoBD
]);
