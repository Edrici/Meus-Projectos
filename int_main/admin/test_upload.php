<?php
include "../autoload.php";

// Testar status da aplicação
echo "<h2>Diagnóstico de Upload</h2>";
echo "<hr>";

// 1. Verificar diretório de uploads
$upload_dir = "../uploads/fotos/projectos/";
echo "<h3>1. Directório de Uploads</h3>";
echo "Caminho: <code>$upload_dir</code><br>";
echo "Existe: <strong>" . (file_exists($upload_dir) ? "✓ SIM" : "✗ NÃO") . "</strong><br>";
if(file_exists($upload_dir)) {
    echo "Permissões: <code>" . substr(sprintf('%o', fileperms($upload_dir)), -4) . "</code><br>";
    echo "Editável: <strong>" . (is_writable($upload_dir) ? "✓ SIM" : "✗ NÃO") . "</strong><br>";
}
echo "<br>";

// 2. Verificar configuração PHP
echo "<h3>2. Configuração PHP</h3>";
echo "upload_max_filesize: <code>" . ini_get('upload_max_filesize') . "</code><br>";
echo "post_max_size: <code>" . ini_get('post_max_size') . "</code><br>";
echo "max_execution_time: <code>" . ini_get('max_execution_time') . "</code><br>";
echo "<br>";

// 3. Verificar conexão BD
echo "<h3>3. Conexão com Base de Dados</h3>";
try {
    $conn = buscaConexao();
    echo "Status: <strong>✓ Conectado</strong><br>";
    
    // Verificar tabela projecto
    $result = $conn->query("SHOW TABLES LIKE 'projecto'");
    if($result && $result->num_rows > 0) {
        echo "Tabela 'projecto': <strong>✓ Existe</strong><br>";
        
        // Verificar campos
        $fields = $conn->query("DESCRIBE projecto");
        echo "Campos:<br>";
        echo "<ul>";
        while($row = $fields->fetch_assoc()) {
            echo "<li><code>" . $row['Field'] . "</code> - " . $row['Type'] . "</li>";
        }
        echo "</ul>";
        
        // Contar registos
        $count = $conn->query("SELECT COUNT(*) as total FROM projecto");
        $row = $count->fetch_assoc();
        echo "Total de projectos: <strong>" . $row['total'] . "</strong><br>";
    } else {
        echo "Tabela 'projecto': <strong>✗ Não encontrada</strong><br>";
    }
} catch (Exception $e) {
    echo "Status: <strong>✗ ERRO: " . $e->getMessage() . "</strong><br>";
}
echo "<br>";

// 4. Verificar autenticação
echo "<h3>4. Autenticação</h3>";
echo "UID Cookie: <code>" . ($_COOKIE['uid'] ?? 'NÃO DEFINIDO') . "</code><br>";
echo "User Cookie: <code>" . ($_COOKIE['user'] ?? 'NÃO DEFINIDO') . "</code><br>";
echo "<br>";

// 5. Listar ficheiros no directório
echo "<h3>5. Ficheiros no Directório</h3>";
if(file_exists($upload_dir)) {
    $files = scandir($upload_dir);
    $files = array_diff($files, array('.', '..'));
    if(count($files) > 0) {
        echo "Total: " . count($files) . " ficheiros<br>";
        echo "<ul>";
        foreach($files as $file) {
            $size = filesize($upload_dir . $file);
            echo "<li>$file (" . round($size / 1024, 2) . " KB)</li>";
        }
        echo "</ul>";
    } else {
        echo "Directório vazio<br>";
    }
}
echo "<br>";

// 6. Erro logs
echo "<h3>6. Últimos Erros (error_log)</h3>";
echo "<pre>";
$error_log = ini_get('error_log');
echo "Ficheiro: $error_log\n\n";
if(file_exists($error_log)) {
    $lines = file($error_log);
    $recent = array_slice($lines, -20);
    foreach($recent as $line) {
        echo htmlspecialchars($line);
    }
} else {
    echo "Ficheiro não encontrado";
}
echo "</pre>";
?>
