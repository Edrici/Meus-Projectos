<?php
include "../autoload.php";
require_once __DIR__ . '/../classes/EmailHelper.php';

// #codebase

if(isset($_POST['codigo_inscricao']) && isset($_FILES['comprovativo'])) {
    $codigo = htmlspecialchars($_POST['codigo_inscricao'], ENT_QUOTES, 'UTF-8');
    $upload_path = "../upload/comprovantes/";
    
    // Verificar se o diretório existe, se não, criar
    if (!file_exists($upload_path)) {
        mkdir($upload_path, 0777, true);
    }
    
    // Verificar tipo de arquivo
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
    if (!in_array($_FILES['comprovativo']['type'], $allowed_types)) {
        header("Location: ../consultar-inscricao.php?codigo=$codigo&error=tipo_arquivo");
        exit;
    }
    
    // Verificar tamanho do arquivo (máximo 5MB)
    if ($_FILES['comprovativo']['size'] > 5 * 1024 * 1024) {
        header("Location: ../consultar-inscricao.php?codigo=$codigo&error=tamanho_arquivo");
        exit;
    }
    
    // Gerar nome único para o arquivo
    $filename = uniqid() . "_" . $_FILES['comprovativo']['name'];
    $target_file = $upload_path . $filename;
    
    // Buscar a inscrição no banco de dados
    $conn = buscaConexao();
    $stmt = $conn->prepare("SELECT i.*, c.nome as candidato_nome, c.enc_email as email 
                           FROM inscricao i 
                           JOIN candidato c ON i.candidato_id = c.id 
                           WHERE i.codigo_inscricao = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $result = $stmt->get_result();
    $inscricao = $result->fetch_assoc();
    $stmt->close();
    
    if (!$inscricao) {
        header("Location: ../consultar-inscricao.php?error=inscricao_nao_encontrada");
        exit;
    }
    
    // Verificar se a inscrição foi aprovada (estado = 1)
    if ($inscricao['estado'] != '1') {
        header("Location: ../consultar-inscricao.php?codigo=$codigo&error=inscricao_nao_aprovada");
        exit;
    }
    
    // Fazer upload do arquivo
    if (move_uploaded_file($_FILES['comprovativo']['tmp_name'], $target_file)) {
        // Atualizar o registro na base de dados
        $file_path = "/upload/comprovantes/" . $filename; // Caminho relativo para armazenar no banco
        
        // Atualizar a inscrição com o comprovativo sem mudar o estado
        // Mantém o estado 1 (aprovado) e apenas registra o comprovativo
        $stmt = $conn->prepare("UPDATE inscricao SET 
                              comprovativo_pagamento = ?, 
                              data_upload_comprovativo = NOW(),
                              data_alteracao = NOW()
                              WHERE codigo_inscricao = ?");
        $stmt->bind_param("ss", $file_path, $codigo);
        
        if ($stmt->execute()) {
            $stmt->close();
            
            // Enviar e-mail para o admin informando sobre o novo comprovativo
            $admin_email = "patriciomuzubisimao@gmail.com"; // Substitua pelo e-mail do admin
            
            $emailHelper = new EmailHelper();
            $assunto = "Novo Comprovativo de Pagamento - Codigo: $codigo";
            
            $mensagem = "<p>Olá Administrador,</p>"
                . "<p>Um novo comprovativo de pagamento foi enviado.</p>"
                . "<p><b>Código de inscrição:</b> $codigo</p>"
                . "<p><b>Candidato:</b> {$inscricao['candidato_nome']}</p>"
                . "<p><b>Data de envio:</b> " . date('d/m/Y H:i:s') . "</p>"
                . "<p>Acesse o painel administrativo para verificar o comprovativo e confirmar o pagamento.</p>"
                . "<br><p>Atenciosamente,<br>Sistema LIBEA</p>";
            
            $emailHelper->enviarEmailGenerico($admin_email, "Administrador LIBEA", $assunto, $mensagem);
            
            // Redirecionar com mensagem de sucesso
            header("Location: ../consultar-inscricao.php?codigo=$codigo&success=1");
            exit;
        }
    }
    
    // Se chegou aqui, houve erro no upload ou na atualização do banco
    header("Location: ../consultar-inscricao.php?codigo=$codigo&error=falha_upload");
    exit;
} else {
    // Redirecionar para a página inicial se não houver dados
    header("Location: ../index.php");
    exit;
}
