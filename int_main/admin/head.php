<?php
/**
 * Proteção de acesso ao painel administrativo
 * 
 * Verifica se o usuário está logado e redireciona para a página de login caso não esteja.
 * Também configura headers anti-cache para evitar acesso após o logout usando o botão voltar.
 */
$titulo = "Dashboard";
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


$fotoHeader = 'assets1/images/avatar-default.png'; // fallback

if (isset($_SESSION['admin_id'])) {
    $conn = buscaConexao();

    $stmt = $conn->prepare("SELECT foto FROM perfil WHERE usuario_id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if (!empty($row['foto'])) {
            $fotoHeader = '../' . $row['foto'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-PT">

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
	<link rel="shortcut icon" type="image/x-icon" href="assets1/#" />
	
	<!-- PAGE TITLE HERE ============================================= -->
	<title><?php echo $titulo;?> | IntMain</title>
	
	<!-- MOBILE SPECIFIC ============================================= -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!--[if lt IE 9]>
	<script src="assets/js/html5shiv.min.js"></script>
	<script src="assets/js/respond.min.js"></script>
	<![endif]-->
	
	
	<!-- All PLUGINS CSS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets1/css/assets.css">
	<link rel="stylesheet" type="text/css" href="assets1/vendors/calendar/fullcalendar.css">
	
	<!-- TYPOGRAPHY ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets1/css/typography.css">
	
	<!-- SHORTCODES ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets1/css/shortcodes/shortcodes.css">
	
	<!-- STYLESHEETS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets1/css/style.css">
	<link rel="stylesheet" type="text/css" href="assets1/css/dashboard.css">
	<link class="skin" rel="stylesheet" type="text/css" href="assets1/css/color/color-1.css">

	<link class="skin" rel="stylesheet" type="text/css" href="../assets/css/dataTables.bootstrap4.css">
	<link class="skin" rel="stylesheet" type="text/css" href="../assets/css/responsive.bootstrap4.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="assets1/css/custom.css">
	<link rel="stylesheet" href="https://unpkg.com/cropperjs/dist/cropper.min.css">
	<script src="https://unpkg.com/cropperjs/dist/cropper.min.js"></script>
</head>
<body class="ttr-opened-sidebar ttr-pinned-sidebar">

	<!--Loader global start-->
	<div id="ftco-loader" class="show fullscreen">
		<svg class="circular" width="48px" height="48px">
			<circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
			<circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/>
		</svg>
	</div>

	<!-- header start -->
	<header class="ttr-header">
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
						<img alt="" class="ttr-logo-mobile" src="#" width="30" height="30">
						<img alt="" class="ttr-logo-desktop" src="#" width="160" height="27">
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
						<a href="#" class="ttr-material-button ttr-submenu-toggle"><span class="ttr-user-avatar"><img 
						src="<?php echo htmlspecialchars($fotoHeader, ENT_QUOTES, 'UTF-8'); ?>" 
						alt="Foto do utilizador"
						width="32"
						height="32"
						style="object-fit: cover; border-radius: 50%;"></span></a>
						<div class="ttr-header-submenu">
							<ul>
								<li>
									<a href="./perfil.php">
										Perfil
									</a>
								</li>

								<li><a href="./logout.php">Sair</a></li>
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
				<a href="#"><img alt="" src="assets1/images/intmain.jpg" width="122" height="27"></a>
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
						<a href="./index.php" class="ttr-material-button">
							<span class="ttr-icon"><i class="fa-solid fa-gauge-high"></i></i></span>
							<span class="ttr-label">Dashboard</span>
						</a>
					</li>
					
					
					<!-- Gestão de Projectos e depoimentos -->
					<li class="<?php echo (in_array($current_page, ['projecto.php', 'testemunho.php']) ? 'active show' : ''); ?>">
						<a href="#" class="ttr-material-button">
							<span class="ttr-icon"><i class="fa-solid fa-briefcase"></i></span>
							<span class="ttr-label">Gestão de Portfólio</span>
							<span class="ttr-arrow-icon"><i class="fa fa-angle-down"></i></span>
						</a>
						<ul>
							<li>
								<a href="projecto.php" class="ttr-material-button <?php echo ($current_page == 'projecto.php' ? 'active' : ''); ?>">
									<span class="ttr-icon">
										<i class="fa-solid fa-diagram-project"></i>
									</span>
									<span class="ttr-label">Projectos</span></a>
							</li>
							<li>
								<a href="testemunho.php" class="ttr-material-button <?php echo ($current_page == 'testemunho.php' ? 'active' : ''); ?>">
									<span class="ttr-icon">
										<i class="fa-solid fa-comments"></i>
									</span>
									<span class="ttr-label">Testemunhos</span></a>
							</li>
						</ul>
					</li>
					<!-- Gestão de Projectos e depoimentos FIM -->
					
					<li class="ttr-seperate"></li>
				</ul>
				<!-- sidebar menu end -->
			</nav>
			<!-- sidebar menu end -->
		</div>
	</div>
	<!-- Left sidebar menu end -->