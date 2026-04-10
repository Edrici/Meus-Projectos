<?php
ob_start();


$host = "localhost";
$user = "root";
$password = ""; // <- Aqui está a senha correta
$bd = "mercado_mk";

// Corrigindo a conexão
$conecta = mysqli_connect($host, $user, $password, $bd) or die("Ocorreu um erro ao conectar a base de dados");

// Autoload das classes
spl_autoload_register(function ($nome){
    require "classes/$nome.php";
});

// Função para retornar a conexão
function buscaConexao(){
    return $GLOBALS['conecta'];
}
