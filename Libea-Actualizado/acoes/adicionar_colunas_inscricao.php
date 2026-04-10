<?php
// Incluir o arquivo autoload que contém a função buscaConexao()
require_once __DIR__ . '/../autoload.php';

// Conectar ao banco de dados
$conn = buscaConexao();

// Verificar se as colunas já existem
$result = $conn->query("SHOW COLUMNS FROM inscricao LIKE 'comprovativo_pagamento'");
$coluna_existe = $result->num_rows > 0;

if (!$coluna_existe) {
    // Adicionar as colunas necessárias à tabela inscricao
    $sql = "ALTER TABLE inscricao 
            ADD COLUMN comprovativo_pagamento VARCHAR(255) NULL,
            ADD COLUMN data_upload_comprovativo TIMESTAMP NULL,
            ADD COLUMN data_pagamento TIMESTAMP NULL";
    
    if ($conn->query($sql) === TRUE) {
        echo "Colunas adicionadas com sucesso à tabela inscricao!";
    } else {
        echo "Erro ao adicionar colunas: " . $conn->error;
    }
} else {
    echo "As colunas já existem na tabela inscricao.";
}

// Fechar conexão
$conn->close();
?>
