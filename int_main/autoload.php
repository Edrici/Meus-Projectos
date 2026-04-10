<?php
ob_start();


$host = "127.0.0.1";
$user = "root";
$password = ""; // <- Aqui está a senha correta
$bd = "intmain";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Corrigindo a conexão
try {
    $conecta = mysqli_connect($host, $user, $password, $bd);
    mysqli_set_charset($conecta, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}       

// Autoload das classes
spl_autoload_register(function ($nome) {
    $arquivo = __DIR__ . "/classes/" . $nome . ".php";

    if (file_exists($arquivo)) {
        require_once $arquivo;
    } else {
        die("Classe não encontrada: " . $arquivo);
    }
});


// Função para retornar a conexão
if (!function_exists('buscaConexao')) {
    function buscaConexao() {
        return $GLOBALS['conecta'];
    }
}

