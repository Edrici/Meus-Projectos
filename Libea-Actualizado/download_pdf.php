<?php
// Nome do curso vindo pela URL
$curso = $_GET['curso'] ?? null;

if ($curso) {
    // Caminho do arquivo PDF
    $filePath = __DIR__ . "/pdfs/{$curso}.pdf";
    
    // Verifica se o arquivo existe
    if (file_exists($filePath)) {
        // Definindo cabeçalhos para download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Content-Length: ' . filesize($filePath));
        
        // Lendo o arquivo
        readfile($filePath);
        exit;
    } else {
        echo "O PDF para o curso <strong>{$curso}</strong> não foi encontrado.";
    }
} else {
    echo "Curso não especificado.";
}
?>
