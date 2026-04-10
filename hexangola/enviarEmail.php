<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $assunto = htmlspecialchars(trim($_POST['assunto'] ?? ''));
    $mensagem = htmlspecialchars(trim($_POST['mensagem'] ?? ''));

    // Validação
    if (!$nome || !$email || !$assunto || !$mensagem) {
        header('Content-Type: application/json');
        echo json_encode([
            "status" => "erro",
            "mensagem" => "Preencha todos os campos correctamente."
        ]);
        exit;
    }

    // CONEXÃO COM A BASE DE DADOS
    $conn = new mysqli("localhost", "root", "", "hexangola");

    if ($conn->connect_error) {
        echo json_encode([
            "status" => "erro",
            "mensagem" => "Erro na conexão com o banco."
        ]);
        exit;
    }

    // GUARDAR MENSAGEM NO BANCO

    $stmt = $conn->prepare("INSERT INTO envioEmail (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $assunto, $mensagem);

    if (!$stmt->execute()) {
        echo json_encode([
            "status" => "erro",
            "mensagem" => "Erro ao guardar mensagem."
        ]);
        exit;
    }

    $stmt->close();

    // ENVIO DE EMAIL
    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'edricisergio2005@gmail.com';
        $mail->Password   = 'rsoe nwvl jaet axaj';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom('edricisergio2005@gmail.com', 'HexaNgola Systems');
        $mail->addAddress('edricisergio2005@gmail.com', 'Suporte Técnico');

        if ($email) {
            $mail->addReplyTo($email, $nome);
        }

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body = "
            <h2>Novo formulário de contacto</h2>
            <p><strong>Nome:</strong> {$nome}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Mensagem:</strong><br>{$mensagem}</p>
        ";

        $mail->send();

        header('Content-Type: application/json');
        echo json_encode([
            "status" => "sucesso",
            "mensagem" => "Mensagem enviada com sucesso!"
        ]);
        exit;

    } catch (Exception $e) {
        echo json_encode([
            "status" => "erro",
            "mensagem" => "Mensagem guardada, mas falha ao enviar email."
        ]);
        exit;
    }
}