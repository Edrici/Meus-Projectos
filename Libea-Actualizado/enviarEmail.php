<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Inclui os arquivos da biblioteca
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Captura os dados do formulário

$email    = $_POST['email'];
$assunto = "Desejo receber mais informações sobre o Libea";

// Cria uma nova instância do PHPMailer
$mail = new PHPMailer(true);
// Defina o charset UTF-8
$mail->CharSet = 'UTF-8';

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
    $mail->setFrom($email); // quem enviou (usuário)
    $mail->addAddress('eliasmarcosddasilva@gmail.com'); // quem recebe (você)

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = "Mensagem Para vindo do site Libea: $assunto";
    $mail->Body    = "
     
        <strong>Email:</strong> $email <br>
       
        <strong>Assunto:</strong> $assunto <br>
        
    ";

    $mail->send();
    echo "Mensagem enviada com sucesso!";
} catch (Exception $e) {
    echo "Erro ao enviar: {$mail->ErrorInfo}";
}
?>
