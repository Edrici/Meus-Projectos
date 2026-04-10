<?php
include "./autoload.php";
$titulo = "Cursos";
include "./head2.php";

$buscaCursos = utils::buscaCursos(1,"", 10000);
?>

<!-- Content -->
<div class="page-content bg-white">
        <!-- inner page banner -->
        <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Nossos Cursos</h1>
				 </div>
            </div>
        </div>
		<!-- Breadcrumb row -->
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="#">Página Inicial</a></li>
					<li>Nossos Cursos</li>
				</ul>
			</div>
		</div>
		<!-- Breadcrumb row END -->
        <!-- inner page banner END -->
		<div class="content-block">
            <!-- About Us -->
			<div class="section-area section-sp1">
                <div class="container">
					 <div class="row">
						
						<div class="col-lg-12 col-md-8 col-sm-12">
							<div class="row">


								<?php
								
								foreach($buscaCursos["data"] as $c){
									$curso = new Curso($c["id"]);
									?>

										<div class="col-md-6 col-lg-4 col-sm-6 m-b30">
											<div class="cours-bx">
												<div class="action-box">
													<img style="object-fit:cover; max-width:100%; max-height: 200px; " src="./admin/<?php echo $curso->foto; ?>" alt="">
													<a href="./curso?id=<?php echo $curso->id; ?>" class="btn">Ler Mais</a>
												</div>
												<div class="info-bx text-center">
													<h5><a href="./curso?id=<?php echo $curso->id; ?>"><?php echo $curso->nome; ?></a></h5>
													<span>Área: <?php echo $curso->campo_area; ?></span>
												</div>
												
											</div>
										</div>
									<?php
								}
								?>
								
								
							</div>
						</div>
					</div>
				</div>
            </div>
        </div>
		<!-- contact area END -->
		
    </div>
    <!-- Content END-->

<?php 
include "./footer.php";
?>