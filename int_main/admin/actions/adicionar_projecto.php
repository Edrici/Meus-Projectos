<?php
include  "../../autoload.php";
header("Content-Type: application/json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

// aceitar data_publicacao opcional ou usar timestamp atual
$data_publicacao = isset($_POST["data_publicacao"]) ? $_POST["data_publicacao"] : date('Y-m-d H:i:s');

$usuario = utils::buscaUsuarioLogado();
if (!$usuario || empty($usuario['id'])) {
    $data['texto'] = 'Usuário inválido ou não autenticado.';
    echo json_encode($data);
    exit;
}

$usuario_id = (int) $usuario['id'];


// Diretório de destino (relativo a admin/actions)
$diretorio = "../uploads/fotos/projectos/";
if (!file_exists($diretorio)) mkdir($diretorio, 0755, true);

// Validações básicas
if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
    $data['texto'] = 'Erro no upload: nenhum ficheiro enviado ou upload falhou.';
    error_log('[adicionar_projecto] upload falhou: ' . ($_FILES['imagem']['error'] ?? 'no_file'));
    echo json_encode($data);
    exit;
}

$allowed = ['jpg','jpeg','png','webp'];
$ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    $data['texto'] = 'Tipo de ficheiro não permitido.';
    echo json_encode($data);
    exit;
}

$maxSize = 5 * 1024 * 1024; // 5MB
if ($_FILES['imagem']['size'] > $maxSize) {
    $data['texto'] = 'Ficheiro excede o tamanho máximo de 5MB.';
    echo json_encode($data);
    exit;
}

$novo_nome = uniqid('proj_') . '.' . $ext;
$tmp_file = $_FILES['imagem']['tmp_name'];
$target_path = $diretorio . $novo_nome;

if (!move_uploaded_file($tmp_file, $target_path)) {
    $data['texto'] = 'Falha ao gravar o ficheiro no servidor.';
    error_log('[adicionar_projecto] move_uploaded_file falhou: ' . $target_path);
    echo json_encode($data);
    exit;
}

$imagem = 'uploads/fotos/projectos/' . $novo_nome;

// obter titulo e categoria do form
$titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
$categoria = isset($_POST['categoria']) ? trim($_POST['categoria']) : '';

$conn = buscaConexao();
$stmt = $conn->prepare("INSERT INTO projecto (imagem, data_publicacao, usuario_id, titulo, categoria) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    $data['texto'] = 'Erro interno (prepare).';
    error_log('[adicionar_projecto] prepare error: ' . $conn->error);
    echo json_encode($data);
    exit;
}

$stmt->bind_param('ssiss', $imagem, $data_publicacao, $usuario_id, $titulo, $categoria);
if (!$stmt->execute()) {
    $data['texto'] = 'Erro ao inserir projecto.';
    error_log('[adicionar_projecto] execute error: ' . $stmt->error);
    $stmt->close();
    echo json_encode($data);
    exit;
}

$novoProjectoID = $conn->insert_id;
$stmt->close();

$stmt = $conn->prepare('SELECT id, imagem, titulo, categoria, data_publicacao, usuario_id FROM projecto WHERE id = ?');
$stmt->bind_param('i', $novoProjectoID);
$stmt->execute();
$res = $stmt->get_result();
$novoProjecto = $res->fetch_assoc();
$stmt->close();

$data['texto'] = null;
$data['estado'] = 'ok';
$data['novo_projecto'] = $novoProjecto;

echo json_encode($data);

?>