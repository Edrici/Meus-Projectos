<?php
/**
 * Proteção de acesso ao painel administrativo
 * 
 * Verifica se o usuário está logado e redireciona para a página de login caso não esteja.
 * Também configura headers anti-cache para evitar acesso após o logout usando o botão voltar.
 */
require_once "../autoload.php";

// Verificar se o usuário está logado
if (!utils::estaLogado()) {
    // Redirecionar para a página de login
    header("Location: login.php");
    exit;
}

// Configurar headers anti-cache para evitar que o usuário possa usar o botão voltar após o logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from educhamp.themetrades.com/demo/admin/courses.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 22 Feb 2019 13:10:19 GMT -->
<head>

	<!-- META ============================================= -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	
	<!-- DESCRIPTION -->
	<meta name="description" content="EduChamp : Education HTML Template" />
	
	<!-- OG -->
	<meta property="og:title" content="EduChamp : Education HTML Template" />
	<meta property="og:description" content="EduChamp : Education HTML Template" />
	<meta property="og:image" content="" />
	<meta name="format-detection" content="telephone=no">
	
	<!-- FAVICONS ICON ============================================= -->
	<link rel="icon" href="../error-404.html" type="image/x-icon" />
	<link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png" />
	
	<!-- PAGE TITLE HERE ============================================= -->
	<title>ADMIN LIBEA - <?php echo $titulo; ?></title>
	
	<!-- MOBILE SPECIFIC ============================================= -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!--[if lt IE 9]>
	<script src="assets/js/html5shiv.min.js"></script>
	<script src="assets/js/respond.min.js"></script>
	<![endif]-->
	
	
	<!-- All PLUGINS CSS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/assets.css">
	<link rel="stylesheet" type="text/css" href="assets/vendors/calendar/fullcalendar.css">
	
	<!-- TYPOGRAPHY ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/typography.css">
	
	<!-- SHORTCODES ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/shortcodes/shortcodes.css">
	
	<!-- STYLESHEETS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/style.css">
	<link rel="stylesheet" type="text/css" href="assets/css/dashboard.css">
	<link class="skin" rel="stylesheet" type="text/css" href="assets/css/color/color-1.css">

	<link class="skin" rel="stylesheet" type="text/css" href="../assets/css/dataTables.bootstrap4.css">
	<link class="skin" rel="stylesheet" type="text/css" href="../assets/css/responsive.bootstrap4.css">
	
</head>
<body class="ttr-opened-sidebar ttr-pinned-sidebar">
	
	<!-- header start -->
	<header class="ttr-header" style="background-color: blue;">
		<div class="ttr-header-wrapper">
			<!--sidebar menu toggler start -->
			<div class="ttr-toggle-sidebar ttr-material-button">
				<i class="ti-close ttr-open-icon"></i>
				<i class="ti-menu ttr-close-icon"></i>
			</div>
			<!--sidebar menu toggler end -->
			<!--logo start -->
			<div class="ttr-logo-box">
				<div>
					<a href="./" class="ttr-logo">
						<img alt="" class="ttr-logo-mobile" src="assets/images/logo-mobile.png" width="30" height="30">
						<img alt="" class="ttr-logo-desktop" src="assets/images/logo-branco.png" width="160" height="27">
					</a>
				</div>
			</div>
			<!--logo end -->
			<div class="ttr-header-menu">
				<!-- header left menu start -->
				<ul class="ttr-header-navigation">
					<li>
						
					</li>
				</ul>
				<!-- header left menu end -->
			</div>
			<div class="ttr-header-right ttr-with-seperator">
				<!-- header right menu start -->
				<ul class="ttr-header-navigation">
					<li>
						<a href="#" class="ttr-material-button ttr-submenu-toggle"><span class="ttr-user-avatar"><img alt="" src="assets/images/testimonials/paulito.jpg" width="32" height="32"></span></a>
						<div class="ttr-header-submenu">
							<ul>
								<li><a href="#">Meu perfil</a></li>
								<li><a href="logout.php">Sair</a></li>
							</ul>
						</div>
					</li>
				</ul>
				<!-- header right menu end -->
			</div>
			<!--header search panel start -->
			<div class="ttr-search-bar">
				<form class="ttr-search-form">
					<div class="ttr-search-input-wrapper">
						<input type="text" name="qq" placeholder="Pesquisar..." class="ttr-search-input">
						<button type="submit" name="search" class="ttr-search-submit"><i class="ti-arrow-right"></i></button>
					</div>
					<span class="ttr-search-close ttr-search-toggle">
						<i class="ti-close"></i>
					</span>
				</form>
			</div>
			<!--header search panel end -->
		</div>
	</header>
	<!-- header end -->
	<!-- Left sidebar menu start -->
	<div class="ttr-sidebar">
		<div class="ttr-sidebar-wrapper content-scroll">
			<!-- side menu logo start -->
			<div class="ttr-sidebar-logo">
				<a href="#"><img alt="" src="assets/images/logo.png" width="122" height="27"></a>
				<!-- <div class="ttr-sidebar-pin-button" title="Pin/Unpin Menu">
					<i class="material-icons ttr-fixed-icon">gps_fixed</i>
					<i class="material-icons ttr-not-fixed-icon">gps_not_fixed</i>
				</div> -->
				<div class="ttr-sidebar-toggle-button">
					<i class="ti-arrow-left"></i>
				</div>
			</div>
			<!-- side menu logo end -->
			<?php 
			$current_page = basename($_SERVER['PHP_SELF']);
			?>
			<!-- sidebar menu start -->
			<nav class="ttr-sidebar-navi">
				<ul>
					<li class="<?php echo ($current_page == 'index.php' ? 'active' : ''); ?>">
						<a href="index.php" class="ttr-material-button">
							<span class="ttr-icon"><i class="ti-home"></i></span>
							<span class="ttr-label">Dashboard</span>
						</a>
					</li>
					
					<!-- Gestão de Inscrições e Matrículas -->
					<li class="<?php echo (in_array($current_page, ['inscricoes.php', 'realizar-matricula.php']) ? 'active show' : ''); ?>">
						<a href="#" class="ttr-material-button">
							<span class="ttr-icon"><i class="ti-clipboard"></i></span>
							<span class="ttr-label">Inscrições e Matrículas</span>
							<span class="ttr-arrow-icon"><i class="fa fa-angle-down"></i></span>
						</a>
						<ul>
							<li>
								<a href="inscricoes.php?estado=pendente" class="ttr-material-button"><span class="ttr-label">Candidaturas Pendentes</span></a>
							</li>
							<li>
								<a href="inscricoes.php?estado=aprovado" class="ttr-material-button"><span class="ttr-label">Aprovados</span></a>
							</li>
							<li>
								<a href="inscricoes.php?estado=pagamento_pago" class="ttr-material-button"><span class="ttr-label">Pagamentos Confirmados</span></a>
							</li>
							<li>
								<a href="inscricoes.php" class="ttr-material-button"><span class="ttr-label">Todas as Inscrições</span></a>
							</li>
						</ul>
					</li>
					
					<!-- Gestão Acadêmica -->
					<li class="<?php echo (in_array($current_page, ['cursos.php', 'sala.php', 'turma.php']) ? 'active show' : ''); ?>">
						<a href="#" class="ttr-material-button">
							<span class="ttr-icon"><i class="ti-book"></i></span>
							<span class="ttr-label">Gestão Acadêmica</span>
							<span class="ttr-arrow-icon"><i class="fa fa-angle-down"></i></span>
						</a>
						<ul>
							<li>
								<a href="cursos.php" class="ttr-material-button <?php echo ($current_page == 'cursos.php' ? 'active' : ''); ?>"><span class="ttr-label">Cursos</span></a>
							</li>
							<li>
								<a href="sala.php" class="ttr-material-button <?php echo ($current_page == 'sala.php' ? 'active' : ''); ?>"><span class="ttr-label">Salas</span></a>
							</li>
							<li>
								<a href="turma.php" class="ttr-material-button <?php echo ($current_page == 'turma.php' ? 'active' : ''); ?>"><span class="ttr-label">Turmas</span></a>
							</li>
						</ul>
					</li>
					
					<!-- Gestão de Pessoas -->
					<li class="<?php echo (in_array($current_page, ['funcionario.php', 'usuarios.php']) ? 'active show' : ''); ?>">
						<a href="#" class="ttr-material-button">
							<span class="ttr-icon"><i class="ti-user"></i></span>
							<span class="ttr-label">Gestão de Pessoas</span>
							<span class="ttr-arrow-icon"><i class="fa fa-angle-down"></i></span>
						</a>
						<ul>
							<li>
								<a href="funcionario.php" class="ttr-material-button <?php echo ($current_page == 'funcionario.php' ? 'active' : ''); ?>"><span class="ttr-label">Funcionários</span></a>
							</li>
							<li>
								<a href="usuarios.php" class="ttr-material-button <?php echo ($current_page == 'usuarios.php' ? 'active' : ''); ?>"><span class="ttr-label">Usuários do Sistema</span></a>
							</li>
						</ul>
					</li>
					
					<!-- Comunicação -->
					<li class="<?php echo (in_array($current_page, ['noticias.php', 'evento.php', 'testemunho.php']) ? 'active show' : ''); ?>">
						<a href="#" class="ttr-material-button">
							<span class="ttr-icon"><i class="ti-announcement"></i></span>
							<span class="ttr-label">Comunicação</span>
							<span class="ttr-arrow-icon"><i class="fa fa-angle-down"></i></span>
						</a>
						<ul>
							<li>
								<a href="noticias.php" class="ttr-material-button <?php echo ($current_page == 'noticias.php' ? 'active' : ''); ?>"><span class="ttr-label">Notícias</span></a>
							</li>
							<li>
								<a href="evento.php" class="ttr-material-button <?php echo ($current_page == 'evento.php' ? 'active' : ''); ?>"><span class="ttr-label">Eventos</span></a>
							</li>
							<li>
								<a href="testemunho.php" class="ttr-material-button <?php echo ($current_page == 'testemunho.php' ? 'active' : ''); ?>"><span class="ttr-label">Testemunhos</span></a>
							</li>
						</ul>
					</li>
					
					
					<li class="ttr-seperate"></li>
				</ul>
				<!-- sidebar menu end -->
			</nav>
			<!-- sidebar menu end -->
		</div>
	</div>
	<!-- Left sidebar menu end -->