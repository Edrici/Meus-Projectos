<?php
include "autoload.php";

// Conectar ao banco de dados
$conn = buscaConexao();

// Verificar a estrutura da tabela pessoa
$sql = "DESCRIBE pessoa";
$result = $conn->query($sql);

if ($result) {
    echo "<h2>Estrutura da tabela pessoa:</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Chave</th><th>Padrão</th><th>Extra</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "Erro ao verificar a estrutura da tabela: " . $conn->error;
}

$conn->close();
?>
