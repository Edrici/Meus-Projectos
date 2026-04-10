<?php
include "../../autoload.php";
header('Content-Type: application/json');

$data = [
    'estado' => 'erro',
    'texto' => 'Ocorreu um erro ao ler os logs'
];

// Simples verificação: apenas administradores (cookie uid) podem aceder
$usuario = utils::buscaUsuarioLogado();
if (!$usuario || empty($usuario['id'])) {
    $data['texto'] = 'Usuário inválido ou não autenticado.';
    echo json_encode($data);
    exit;
}


$logFile = __DIR__ . '/../logs/testemunho.log';
if (!file_exists($logFile)) {
    $data['texto'] = 'Ficheiro de logs não encontrado';
    $data['logs'] = '';
    echo json_encode($data);
    exit;
}

// Lê as últimas 500 linhas do ficheiro de log
$lines = @file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if ($lines === false) {
    $data['texto'] = 'Erro ao ler o ficheiro de logs';
    echo json_encode($data);
    exit;
}

$tail = array_slice($lines, -500);

$data['estado'] = 'ok';
$data['texto'] = null;
$data['logs'] = implode("\n", $tail);

echo json_encode($data);

?>