<?php
include "autoload.php";

// Conectar ao banco de dados
$conn = buscaConexao();

// Verificar a estrutura da tabela turma
$sql = "DESCRIBE turma";
$result = $conn->query($sql);

if ($result) {
    echo "<h2>Estrutura da tabela turma:</h2>";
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

// Verificar se a tabela tem registros
$sql = "SELECT * FROM turma LIMIT 5";
$result = $conn->query($sql);

if ($result) {
    echo "<h2>Registros da tabela turma:</h2>";
    
    if ($result->num_rows > 0) {
        echo "<table border='1'>";
        
        // Cabeçalho da tabela
        $row = $result->fetch_assoc();
        echo "<tr>";
        foreach ($row as $key => $value) {
            echo "<th>" . $key . "</th>";
        }
        echo "</tr>";
        
        // Reiniciar o ponteiro do resultado
        $result->data_seek(0);
        
        // Dados da tabela
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>" . $value . "</td>";
            }
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "Nenhum registro encontrado na tabela turma.";
    }
} else {
    echo "Erro ao consultar registros: " . $conn->error;
}

// Verificar a estrutura da tabela sala
echo "<h2>Estrutura da tabela sala:</h2>";
$sql = "DESCRIBE sala";
$result = $conn->query($sql);

if ($result) {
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
    echo "Erro ao verificar a estrutura da tabela sala: " . $conn->error;
}

$conn->close();
?>
