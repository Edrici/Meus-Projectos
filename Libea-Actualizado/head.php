<!DOCTYPE html>
<html lang="pt-br">

<head>

	<!-- META ============================================= -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	
	<!-- DESCRIÇÃO -->
	<meta name="description" content="EduChamp : Template HTML de Educação" />
	
	<!-- OG -->
	<meta property="og:title" content="EduChamp : Template HTML de Educação" />
	<meta property="og:description" content="EduChamp : Template HTML de Educação" />
	<meta property="og:image" content="" />
	<meta name="format-detection" content="telephone=no">
	
	<!-- ÍCONES DE FAVORITO ============================================= -->
	<link rel="icon" href="assets/images/libea.png" type="image/x-icon" />
	<link rel="shortcut icon" type="image/x-icon" href="assets/images/libea.png" />
	
	<!-- TÍTULO DA PÁGINA AQUI ============================================= -->
	<title>IMP - Libea: Instituto Educacional</title>
	
	<!-- CONFIGURAÇÕES MOBILE ============================================= -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!--[if lt IE 9]>
	<script src="assets/js/html5shiv.min.js"></script>
	<script src="assets/js/respond.min.js"></script>
	<![endif]-->
	
	<!-- TODOS OS CSS DE PLUGINS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/assets.css">
	
	<!-- TIPOGRAFIA ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/typography.css">
	
	<!-- SHORTCODES ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/shortcodes/shortcodes.css">
	
	<!-- ESTILOS ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/css/style.css">
	<link class="skin" rel="stylesheet" type="text/css" href="assets/css/color/color-1.css">
	
	<!-- CSS DO SLIDER REVOLUTION ============================================= -->
	<link rel="stylesheet" type="text/css" href="assets/vendors/revolution/css/layers.css">
	<link rel="stylesheet" type="text/css" href="assets/vendors/revolution/css/settings.css">
	<link rel="stylesheet" type="text/css" href="assets/vendors/revolution/css/navigation.css">
	<!-- FIM DO SLIDER REVOLUTION -->	


	<!-- CSS DO PLUGIN DE GALERIA ============================================= -->
	 <style>
/* Oculta todo o conteúdo da página */
body {
  overflow: hidden;
}

.page-wraper {
  display: none;
}


		/* Preloader tela cheia */
#preloader {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: #ffffff; /* Ou use gradiente ou cor da sua identidade visual */
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

/* Centralização */
.loader-container {
  position: relative;
  width: 150px;
  height: 150px;
}

/* Logotipo central */
.logo {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 2;
}

/* Anel giratório */
.rotating-ring::before {
  content: "";
  width: 100%;
  height: 100%;
  border: 4px solid #007bff;      /* cor da roda */
  border-top: 4px solid transparent;
  border-radius: 50%;
  animation: spin 1.5s linear infinite;
  position: absolute;
  top: 0;
  left: 0;
  z-index: 1;
}

/* Animação de rotação */
@keyframes spin {
  0%   { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

	 </style>
</head>

<!-- FIM DO HEAD -->
<body id="bg">
	


<!-- Preloader com roda girando -->
<div id="preloader">
  <div class="loader-container">
    <div class="rotating-ring">
      <img src="assets/images/libea.png" alt="Logotipo" class="logo">
    </div>
  </div>
</div>

<div class="page-wraper">

	<!-- Topo do Cabeçalho ==== -->
    <header class="header rs-nav header-transparent">
		<div class="top-bar">
			<div class="container">
				<div class="row d-flex justify-content-end">
					<div class="topbar-right">
						<ul>
							<li><a href="./admin/" target="_blank">Entrar</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="sticky-header navbar-expand-lg">
            <div class="menu-bar clearfix">
                <div class="container clearfix">
					<!-- Logo do Cabeçalho ==== -->
					<div class="menu-logo">
						<a href="./" ><img src="assets/images/logo-branco.png" alt=""></a>
					</div>
					<!-- Botão do Menu Mobile ==== -->
                    <button class="navbar-toggler collapsed menuicon justify-content-end" type="button" data-toggle="collapse" data-target="#menuDropdown" aria-controls="menuDropdown" aria-expanded="false" aria-label="Alternar navegação">
						<span></span>
						<span></span>
						<span></span>
					</button>
					
					<!-- Barra de Busca ==== -->
                    <div class="nav-search-bar">
                        <form action="#">
                            <input name="search" value="" type="text" class="form-control" placeholder="Digite para buscar">
                            <span><i class="ti-search"></i></span>
                        </form>
						<span id="search-remove"><i class="ti-close"></i></span>
                    </div>
					<!-- Menu de Navegação ==== -->
                    <div class="menu-links navbar-collapse collapse justify-content-start" id="menuDropdown">
						<div class="menu-logo">
							<a href="index.html"><img src="assets/images/logo.png" alt=""></a>
						</div>
                        <ul class="nav navbar-nav">	
                            
							<li class="<?php if($titulo == "Página Inicial"){ echo "active"; }?>"><a href="./">
                                Início</a>
								
							</li>
							<li class="<?php if($titulo == "Sobre"){ echo "active"; }?>"><a href="./sobre">Sobre</a>
								
							</li>
							<li class="<?php if($titulo == "Cursos" || $titulo == "Curso"){ echo "active"; }?>"><a href="./cursos">Cursos </a>
								
							</li>
							<li class="<?php if($titulo == "Eventos" || $titulo == "Evento"){ echo "active"; }?>"><a href="./eventos">Eventos</a>

                            <li class="<?php if($titulo == "Notícias" || $titulo == "Notícia"){ echo "active"; }?>"><a href="./noticias">Notícias</a>
								
							</li>
							<li class="<?php if($titulo == "Contactos"){ echo "active"; }?>"><a href="./contactos">Contacto</a>
							
							</li>
                        </ul>
                        <div class="menu-btn">
                            <a href="./inscricao" class="btn btn-primary <?php if($titulo == "Inscrição"){ echo "active"; }?>">Inscrever-se</a>
                            <a href="./consultar-inscricao" class="btn btn-outline-secondary <?php if($titulo == "Consultar Inscrição"){ echo "active"; }?>">Consultar Inscrição</a>
                        </div>
                        <ul class="nav navbar-nav">
						</ul>
						<div class="nav-social-link">
							<a href="javascript:;"><i class="fa fa-facebook"></i></a>
							<a href="javascript:;"><i class="fa fa-google-plus"></i></a>
							<a href="javascript:;"><i class="fa fa-linkedin"></i></a>
						</div>
                    </div>
					<!-- Fim do Menu de Navegação ==== -->
                </div>
            </div>
        </div>
    </header>
    <!-- Fim do Topo do Cabeçalho ==== -->
