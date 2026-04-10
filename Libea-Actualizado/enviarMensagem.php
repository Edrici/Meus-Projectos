<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Inclui os arquivos da biblioteca
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Captura os dados do formulário
$nome     = $_POST['name'];
$email    = $_POST['email'];
$telefone = $_POST['phone'];
$assunto  = $_POST['subject'];
$mensagem = $_POST['message'];

// Cria uma nova instância do PHPMailer
$mail = new PHPMailer(true);

try {
    // Configurações do servidor SMTP do Gmail
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'eliasmarcosddasilva@gmail.com';      // <- Seu email Gmail
    $mail->Password   = 'qlyq uwow snix splk';     // <- Senha de app do Gmail
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Remetente e destinatário
    $mail->setFrom($email, $nome); // quem enviou (usuário)
    $mail->addAddress('SEUEMAIL@gmail.com'); // quem recebe (você)

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = "Mensagem Para so site do Libea: $assunto";
    $mail->Body    = "
        <strong>Nome:</strong> $nome <br>
        <strong>Email:</strong> $email <br>
        <strong>Telefone:</strong> $telefone <br>
        <strong>Assunto:</strong> $assunto <br>
        <strong>Mensagem:</strong><br>$mensagem
    ";

    $mail->send();
    echo "Mensagem enviada com sucesso!";
} catch (Exception $e) {
    echo "Erro ao enviar: {$mail->ErrorInfo}";
}
?>
