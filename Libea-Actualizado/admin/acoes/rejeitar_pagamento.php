<?php
include "../../autoload.php";
require_once __DIR__ . '/../../classes/EmailHelper.php';

// Verificar se o usuário está logado
if(!utils::estaLogado()){
    header("Location: ../login.php");
    exit;
}

// Verificar se o código foi fornecido
if(!isset($_GET['codigo'])) {
    header("Location: ../inscricoes.php?error=parametros_faltando");
    exit;
}

$codigo = htmlspecialchars($_GET['codigo']);

// Buscar a inscrição pelo código
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT i.*, ca.nome as candidato_nome, ca.email, cu.nome as curso_nome
                        FROM inscricao i 
                        JOIN candidato ca ON i.candidato_id = ca.id
                        JOIN curso cu ON ca.curso_id = cu.id
                        WHERE i.codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$stmt->execute();
$result = $stmt->get_result();
$inscricao = $result->fetch_assoc();
$stmt->close();

// Verificar se a inscrição é válida e tem comprovativo
if(!$inscricao) {
    header("Location: ../inscricoes.php?error=inscricao_invalida");
    exit;
}

// Verificar se tem comprovativo de pagamento
if(empty($inscricao['comprovativo_pagamento'])) {
    header("Location: ../inscricoes.php?error=sem_comprovativo");
    exit;
}

// Atualizar o estado da inscrição para 4 (pagamento rejeitado)
// 0 = pendente, 1 = aprovado/pagamento confirmado, 2 = rejeitado, 3 = pagamento em análise, 4 = pagamento rejeitado, 5 = matriculado
$stmt = $conn->prepare("UPDATE inscricao SET 
                        estado = 4, 
                        data_alteracao = NOW() 
                        WHERE codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$success = $stmt->execute();
$stmt->close();

if(!$success) {
    header("Location: ../inscricoes.php?error=erro_ao_rejeitar_pagamento");
    exit;
}

// Enviar email ao candidato informando que o pagamento foi rejeitado
if(!empty($inscricao['email'])) {
    $emailHelper = new EmailHelper();
    
    // Verificar se existe o método específico para rejeição de pagamento
    if(method_exists($emailHelper, 'enviarEmailPagamentoRejeitado')) {
        $enviado = $emailHelper->enviarEmailPagamentoRejeitado(
            $inscricao['email'],
            $inscricao['candidato_nome'],
            $codigo
        );
    } else {
        // Usar método genérico se o específico não existir
        $assunto = "Pagamento Rejeitado - LIBEA";
        $mensagem = "<p>Olá, <b>{$inscricao['candidato_nome']}</b>!</p>"
            . "<p>Infelizmente, o seu comprovativo de pagamento foi rejeitado pelos seguintes motivos:</p>"
            . "<ul>"
            . "<li>O comprovativo não está legível ou está incompleto</li>"
            . "<li>O valor pago não corresponde ao valor da inscrição</li>"
            . "<li>O pagamento não foi identificado no nosso sistema bancário</li>"
            . "</ul>"
            . "<p><b>Código de inscrição:</b> $codigo</p>"
            . "<p><b>Curso:</b> {$inscricao['curso_nome']}</p>"
            . "<p>Por favor, entre em contato com a secretaria para regularizar sua situação ou envie um novo comprovativo.</p>"
            . "<br><p>Atenciosamente,<br>Secretaria LIBEA</p>";
        
        $enviado = $emailHelper->enviarEmail($inscricao['email'], $inscricao['candidato_nome'], $assunto, $mensagem);
    }
    
    // Registrar o envio do e-mail no log (se a tabela existir)
    $check_table = $conn->query("SHOW TABLES LIKE 'log_emails'");
    if($check_table->num_rows > 0) {
        $log_sql = "INSERT INTO log_emails (inscricao_id, tipo, destinatario, data_envio, sucesso) 
                    VALUES (?, 'rejeicao_pagamento', ?, NOW(), ?)";
        $stmt = $conn->prepare($log_sql);
        $sucesso_int = $enviado ? 1 : 0;
        $stmt->bind_param("isi", $inscricao['id'], $inscricao['email'], $sucesso_int);
        $stmt->execute();
        $stmt->close();
    }
    
    // Redirecionar informando o sucesso
    if($enviado) {
        header("Location: ../inscricoes.php?success=pagamento_rejeitado&email=enviado");
    } else {
        header("Location: ../inscricoes.php?success=pagamento_rejeitado&email=falha");
    }
} else {
    // Redirecionar informando que o pagamento foi rejeitado, mas não havia email para enviar
    header("Location: ../inscricoes.php?success=pagamento_rejeitado&email=sem_email");
}
exit;
// #codebase
