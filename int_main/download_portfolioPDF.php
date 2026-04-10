<?php
require "./autoload.php";

//Caminho do arquivo PDF
$filePath = __DIR__ . "/pdfs/comprovativo_20251201_132655_23920155356_signed.pdf";

// Impedir erros se o arquivo não existir
if (!file_exists($filePath)) {
    die ("Arquivo não encontrado.");
}

// Registar o download no banco de dados
$ip = $_SERVER['REMOTE_ADDR'];
$tn = $_SERVER['HTTP_USER_AGENT'];



$stmt = buscaConexao()->prepare("INSERT INTO downloads_portfolio (ip_usuario, data_download, tipo_navegador) VALUES (?, NOW(), ?)");
$stmt->execute([$ip, $tn]);

// Forçar o download do arquivo PDF
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="comprovativo_20251201_132655_23920155356_signed.pdf"');
header('Content-Length: ' . filesize($filePath));

readfile($filePath);
exit;
?>