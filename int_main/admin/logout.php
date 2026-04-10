<?php
/**
 * Logout Script
 * 
 * Encerra a sessão do usuário e destrói todos os cookies de autenticação.
 * Redireciona para a página de login após o logout.
 */
require_once "../autoload.php";

// Inicia a sessão
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Apagar token do banco de dados
if (isset($_COOKIE['uid'], $_COOKIE['bid'])) {
    $conn = buscaConexao();

    $uid = (int) $_COOKIE['uid'];
    $bid = $_COOKIE['bid'];

    $stmt = $conn->prepare("DELETE FROM seguranca WHERE uid = ? AND bid = ?");
    $stmt->bind_param("is", $uid, $bid);
    $stmt->execute();
    $stmt->close();
}

// Limpar dados da sessão
$_SESSION = array();

// Destruir sessão
session_destroy();

// Parâmetros dos cookies (devem ser iguais aos da criação)
$secure   = isset($_SERVER['HTTPS']);
$httponly = true;

// Apagar cookies corretamente
setcookie("uid", "", [
    'expires'  => time() - 3600,
    'path'     => '/',
    'secure'   => $secure,
    'httponly' => $httponly,
    'samesite' => 'Lax'
]);

setcookie("bid", "", [
    'expires'  => time() - 3600,
    'path'     => '/',
    'secure'   => $secure,
    'httponly' => $httponly,
    'samesite' => 'Lax'
]);

// Garantir que os cookies foram realmente destruídos no navegador
unset($_COOKIE['uid'], $_COOKIE['bid']);

// Redirecionar para a página de login
header("Location: ./login");
exit;
?>