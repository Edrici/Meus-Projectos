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

$codigo = htmlspecialchars($_GET['codigo'] ?? '');

// Buscar a inscrição pelo código
$conn = buscaConexao();
$stmt = $conn->prepare("SELECT i.*, c.nome as candidato_nome, c.enc_email as email, c.curso_id, cu.nome as curso_nome
                        FROM inscricao i 
                        JOIN candidato c ON i.candidato_id = c.id
                        JOIN curso cu ON c.curso_id = cu.id
                        WHERE i.codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$stmt->execute();
$result = $stmt->get_result();
$inscricao = $result->fetch_assoc();
$stmt->close();

if(!$inscricao || $inscricao['estado'] != '0') {
    header("Location: ../inscricoes.php?error=inscricao_nao_encontrada");
    exit;
}

// Atualizar o estado da inscrição para rejeitado (2)
$stmt = $conn->prepare("UPDATE inscricao SET estado = '2', data_alteracao = NOW() WHERE codigo_inscricao = ?");
$stmt->bind_param("s", $codigo);
$success = $stmt->execute();
$stmt->close();

if(!$success) {
    header("Location: ../inscricoes.php?error=erro_ao_rejeitar");
    exit;
}

// Enviar email ao candidato informando da rejeição
if($inscricao && !empty($inscricao['email'])) {
    $emailHelper = new EmailHelper();
    
    // Verificar se existe o método específico para rejeição de inscrição
    if(method_exists($emailHelper, 'enviarEmailInscricaoRejeitada')) {
        $enviado = $emailHelper->enviarEmailInscricaoRejeitada(
            $inscricao['email'],
            $inscricao['candidato_nome'],
            $codigo
        );
    } else {
        // Usar método genérico se o específico não existir
        $assunto = "Inscrição Rejeitada - LIBEA";
        $mensagem = "<p>Olá, <b>{$inscricao['candidato_nome']}</b>!</p>"
            . "<p>Lamentamos informar que a sua inscrição foi rejeitada.</p>"
            . "<p><b>Código de inscrição:</b> $codigo</p>"
            . "<p><b>Curso:</b> {$inscricao['curso_nome']}</p>"
            . "<p>Para mais informações, entre em contato com a secretaria da LIBEA.</p>"
            . "<br><p>Atenciosamente,<br>Secretaria LIBEA</p>";
        
        $enviado = $emailHelper->enviarEmailGenerico($inscricao['email'], $inscricao['candidato_nome'], $assunto, $mensagem);
    }
    
    // Redirecionar com a mensagem apropriada
    if($enviado) {
        header("Location: ../inscricoes.php?success=rejeitada&email=enviado");
    } else {
        header("Location: ../inscricoes.php?success=rejeitada&email=falha");
    }
} else {
    // Redirecionar informando que a inscrição foi rejeitada, mas não havia email para enviar
    header("Location: ../inscricoes.php?success=rejeitada&email=sem_email");
}
exit;

// #codebase
