<?php
/**
 * Logout Script
 * 
 * Encerra a sessão do usuário e destrói todos os cookies de autenticação.
 * Redireciona para a página de login após o logout.
 */
require_once "../autoload.php";

// Iniciar a sessão se ainda não foi iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destruir todos os dados da sessão
$_SESSION = array();
session_destroy();

// Destruir os cookies de autenticação
setcookie("uid", "", time() - 3600, "/");
setcookie("bid", "", time() - 3600, "/");

// Garantir que os cookies foram realmente destruídos no navegador
unset($_COOKIE['uid']);
unset($_COOKIE['bid']);

// Redirecionar para a página de login
header("Location: ./login");
exit;
?>