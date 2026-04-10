<?php
    include_once "../autoload.php";


function verificaAutenticacao() {
    if (!isset($_COOKIE['uid']) || !isset($_COOKIE['bid'])) {
        return false;
    }

    $conn = buscaConexao(); // sua função de conexão com o banco

    $uid = intval($_COOKIE['uid']);
    $bid = $_COOKIE['bid'];

    // Verifica se existe a sessão na tabela seguranca
    $stmt = $conn->prepare("SELECT * FROM seguranca WHERE uid = ? AND bid = ?");
    $stmt->bind_param("is", $uid, $bid);
    $stmt->execute();
    $result = $stmt->get_result();

    // Sessão encontrada?
    if ($result->num_rows > 0) {
        return true;
    } else {
        return false;
    }
}
