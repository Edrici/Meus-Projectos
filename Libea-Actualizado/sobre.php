<?php
include "./autoload.php";
$titulo = "Sobre";
include "./head2.php";
$buscaTestemunho = utils::buscaTestemunho(1,"",100000);

?>

<!-- Inner Content Box ==== -->
<div class="page-content">
        <!-- Page Heading Box ==== -->
        <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Sobre nós</h1>
				 </div>
            </div>
        </div>
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="#">Início</a></li>
					<li>Sobre nós</li>
				</ul>
			</div>
		</div>
		<!-- Page Heading Box END ==== -->
		<!-- Page Content Box ==== -->
		<div class="content-block">
            <!-- About Us ==== -->
			<div class="section-area section-sp1">
                <div class="container">
					 <div class="row">
						<div class="col-lg-6 col-md-12 col-sm-12 m-b30 ">
							<div class="feature-container">
								<div class="feature-md text-white m-b20">
									 <i class="fa fa-university fa-3x text-primary icon-cell"></i> 
								</div>
								<div class="icon-content">
									<h5 class="ttr-tilte">Perfil institucional</h5>
									<p>Fundado pela Engenheira Ana Balbina, o IMPLB está localizado na região de Benfica - Cabolombo, em Luanda. Destaca-se pelo foco no desenvolvimento técnico e profissional dos estudantes, respondendo às exigências do mercado de trabalho angolano.
									</p>
								</div>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 m-b30">
							<div class="feature-container">
								<div class="feature-md text-white m-b20">
									  <i class="fa fa-graduation-cap fa-3x text-success"></i>
								</div>
								<div class="icon-content">
									<h5 class="ttr-tilte">Cursos Oferecido</h5>
									<p>
										<ul>
											<li>
												Informática de Gestão
											</li>
											<li>
												Contabilidade e Gestão
											</li>
											<li>
												Gestão de Empresa
											</li>
										</ul>
									</p>
								</div>
							</div>
						</div>
						<div class="col-lg-3 col-md-6 col-sm-6 m-b30">
							<div class="feature-container">
								<div class="feature-md text-white m-b20">
									<i class="fa fa-handshake-o fa-3x text-warning"></i>
								</div>
								<div class="icon-content">
									<h5 class="ttr-tilte">Valores</h5>
									<p>
										<ul>
											<li>
												Profissionalismo e Liderança
											</li>
											<li>
												Responsabilidade 
											</li>
											<li>
												Inovação
											</li>
										
										</ul>
									</p>
								</div>
							</div>
						</div>
						
					</div>
				</div>
            </div>
			<!-- About Us END ==== -->
            <!-- Our Story ==== -->
			<div class="section-area bg-gray section-sp1 our-story">
				<div class="container">
					<div class="row align-items-center d-flex">
						<div class="col-lg-5 col-md-12 heading-bx">
							<h2 class="m-b10">Missão</h2>
							
							<p>Formar profissionais tecnicamente qualificados, preparados para enfrentar os desafios do mercado de trabalho com ética, competência e responsabilidade, contribuindo para o desenvolvimento sustentável do paí</p>
							
							<h2 class="m-b10">Visão</h2>
							
							<p>Ser reconhecido nacionalmente como um centro de excelência na educação técnica, destacando-se pela qualidade do ensino, inovação tecnológica e compromisso com o crescimento pessoal e 
							profissional dos seus estudantes.</p>
							
						</div>
						<div class="col-lg-7 col-md-12 heading-bx p-lr">
							<div class="video-bx">
								<img src="assets/images/about/pic1.jpg" alt=""/>
								<a href="https://www.youtube.com/watch?v=x_sJzVe9P_8" class="popup-youtube video"><i class="fa fa-play"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Our Story END ==== -->
			
			<!-- About Content ==== -->
			<div class="section-area section-sp2 bg-fix ovbl-dark join-bx text-center" style="background-image:url(assets/images/banner/banner3.png);">
                <div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="join-content-bx text-white">
								<h2>Formar para Transformar</h2>								
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- About Content END ==== -->
			
		</div>
		<!-- Page Content Box END ==== -->
    </div>
    <!-- Inner Content Box END ==== -->

<?php 
include "./footer.php";
?>