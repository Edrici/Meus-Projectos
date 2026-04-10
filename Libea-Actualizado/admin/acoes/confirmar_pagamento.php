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
$stmt = $conn->prepare("SELECT i.*, ca.nome as candidato_nome, ca.enc_email as email, cu.nome as curso_nome
                        FROM inscricao i 
                        JOIN candidato ca ON i.candidato_id = ca.id
                        JOIN curso cu ON ca.curso_id = cu.id
                        WHERE i.codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$stmt->execute();
$result = $stmt->get_result();
$inscricao = $result->fetch_assoc();
$stmt->close();

if(!$inscricao || ($inscricao['estado'] != 1 && $inscricao['estado'] != 3)) {
    header("Location: ../inscricoes.php?error=inscricao_invalida");
    exit;
}

// Atualizar o estado da inscrição para 1 (pagamento confirmado)
// 0 = pendente, 1 = aprovado/pagamento confirmado, 2 = rejeitado, 3 = pagamento em análise, 4 = pagamento rejeitado, 5 = matriculado
$stmt = $conn->prepare("UPDATE inscricao SET 
                        estado = 1, 
                        data_pagamento = NOW(),
                        data_alteracao = NOW() 
                        WHERE codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$success = $stmt->execute();
$stmt->close();

if(!$success) {
    header("Location: ../inscricoes.php?error=erro_ao_confirmar_pagamento");
    exit;
}

// Enviar email ao candidato informando que o pagamento foi confirmado
if(!empty($inscricao['email'])) {
    $emailHelper = new EmailHelper();
    
    // Verificar se existe o método específico para confirmação de pagamento
    if(method_exists($emailHelper, 'enviarEmailPagamentoConfirmado')) {
        $enviado = $emailHelper->enviarEmailPagamentoConfirmado(
            $inscricao['email'],
            $inscricao['candidato_nome'],
            $codigo
        );
    } else {
        // Usar método genérico se o específico não existir
        $assunto = "Pagamento Confirmado - LIBEA";
        $mensagem = "<p>Olá, <b>{$inscricao['candidato_nome']}</b>!</p>"
            . "<p>Seu pagamento foi confirmado com sucesso!</p>"
            . "<p><b>Código de inscrição:</b> $codigo</p>"
            . "<p><b>Curso:</b> {$inscricao['curso_nome']}</p>"
            . "<p>Sua matrícula está quase concluída. Em breve entraremos em contato com mais informações sobre o início das aulas.</p>"
            . "<br><p>Atenciosamente,<br>Secretaria LIBEA</p>";
        
        $enviado = $emailHelper->enviarEmail($inscricao['email'], $inscricao['candidato_nome'], $assunto, $mensagem);
    }
    
    // Redirecionar informando o sucesso
    if($enviado) {
        header("Location: ../inscricoes.php?success=pagamento_confirmado&email=enviado");
    } else {
        header("Location: ../inscricoes.php?success=pagamento_confirmado&email=falha");
    }
} else {
    // Redirecionar informando que o pagamento foi confirmado, mas não havia email para enviar
    header("Location: ../inscricoes.php?success=pagamento_confirmado&email=sem_email");
}
exit;
