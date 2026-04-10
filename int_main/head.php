<?php
include './autoload.php';
$buscaTestemunhos = utils::buscaTestemunho(1,"",10);
$buscaProjectos = utils::buscaProjecto(1,"",10);

$titulo = "Seu projecto começa aqui";
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
	<title>IntMain - <?php echo $titulo; ?></title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
	<link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/android-chrome-192x192.png">

	
	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/animate.css">
	<link rel="stylesheet" href="assets/css/owl.carousel.min.css">
	<link rel="stylesheet" href="assets/css/owl.theme.default.min.css">
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/color/color-1.css">
	<link rel="stylesheet" href="css/testimony-custom.css">
	<link rel="stylesheet" href="css/navbar-icons-custom.css">
	<link rel="stylesheet" href="css/contact-section-custom.css">
	<link rel="stylesheet" href="css/services-icons-custom.css">
	<link rel="stylesheet" href="css/hireme-section-custom.css">
	<link rel="stylesheet" href="css/hero-section-custom.css">
	<link rel="stylesheet" href="assets/css/flaticon.css">
	<link rel="stylesheet" href="css/costumer.css">	
</head>