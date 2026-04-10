<?php
$conexao = mysqli_connect("localhost", "root", "Elias945691151", "sistema-gestao-libea");

if ($conexao) {
    echo "✅ Conexão estabelecida com sucesso!";
} else {
    echo "❌ Erro ao conectar: " . mysqli_connect_error();
}
?>