<?php
/**
 * processar_emails.php
 * 
 * Script para processar a fila de emails em segundo plano
 * Pode ser executado via cron job ou manualmente
 */
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../classes/EmailQueue.php';
require_once __DIR__ . '/../classes/EmailHelper.php';

// Definir tempo limite de execução mais longo
set_time_limit(300); // 5 minutos

// Parâmetros
$limite = isset($_GET['limite']) ? intval($_GET['limite']) : 20;
$apenas_relatorio = isset($_GET['apenas_relatorio']) && $_GET['apenas_relatorio'] == 1;
$modo_web = !isset($_GET['cli']);
$token_seguranca = isset($_GET['token']) ? $_GET['token'] : '';

// Verificar token de segurança (se modo web)
$token_valido = '78sd876f98ds7f98ds7f90ds87f'; // Substitua por um token seguro
if ($modo_web && $token_seguranca !== $token_valido) {
    header('HTTP/1.0 403 Forbidden');
    echo "Acesso não autorizado!";
    exit;
}

// Iniciar processamento
$queue = new EmailQueue();

// Relatório de status
$estatisticas = $queue->getEstatisticas();

// Se for apenas relatório, não processar a fila
if ($apenas_relatorio) {
    if ($modo_web) {
        header('Content-Type: application/json');
    }
    echo json_encode([
        'status' => 'success',
        'estatisticas' => $estatisticas,
        'data' => date('Y-m-d H:i:s'),
        'mensagem' => 'Relatório de status da fila de emails'
    ]);
    exit;
}

// Processar a fila
$resultados = $queue->processarFila($limite);

// Atualizar estatísticas após processamento
$estatisticas = $queue->getEstatisticas();

// Retornar resultados
$resposta = [
    'status' => 'success',
    'processados' => $resultados['enviados'] + $resultados['falhas'],
    'enviados' => $resultados['enviados'],
    'falhas' => $resultados['falhas'],
    'estatisticas' => $estatisticas,
    'data' => date('Y-m-d H:i:s'),
    'mensagem' => "Processamento de emails concluído. {$resultados['enviados']} enviados, {$resultados['falhas']} falhas."
];

if ($modo_web) {
    header('Content-Type: application/json');
}
echo json_encode($resposta);
?>
