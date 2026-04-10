<?php
include "./autoload.php";
$id = $_GET["id"] ?? null;
if($id == null){
	header("Location: ./eventos.php");
	exit;
}

$evento = new Eventos($id);
$titulo = "Curso - ".$evento->titulo;
include "./head2.php";


?>




<!-- Content -->
<div class="page-content bg-white">
        <!-- inner page banner -->
        <div class="page-banner ovbl-dark" style="background-image:url(admin/<?php echo $evento->foto; ?>);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Detalhes do evento - <?php echo $evento->titulo; ?></h1>
				 </div>
            </div>
        </div>
		<!-- Breadcrumb row -->
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="#">Página Inicial</a></li>
					<li>Detalhes do evento - <?php echo $evento->titulo; ?></li>
				</ul>
			</div>
		</div>
		<!-- Breadcrumb row END -->
        <!-- inner page banner END -->
		<div class="content-block">
            <!-- About Us -->
			<div class="section-area section-sp1">
                <div class="container">
					 <div class="row d-flex flex-row-reverse">
                        <div class="col-lg-12 col-md-8 col-sm-12">
                                <div class="courses-post">
                                    <div class="ttr-post-media media-effect">
                                        <a href="#"><img src="./admin/<?php echo $evento->foto; ?>" alt=""></a>
                                    </div>
                                    <div class="ttr-post-info">
                                        <div class="ttr-post-title ">
                                            <h2 class="post-title"><?php echo $evento->titulo; ?></h2>
                                        </div>
                                        <div class="ttr-post-text">
                                            <h6>Descrição</h6>
                                            <p><?php echo $evento->descricao; ?></p>
                                        </div>
                                    </div>
                                </div> 
                          </div>
					</div>
                    
                        <div class="row d-flex flex-row-reverse ">
                            
                            <div class="col-lg-4 col-md-8 col-sm-12 text-center">
                                <h5>Hora de inicio</h5>
                                <p ><?php echo $evento->hora_inicio; ?></p>
                            </div>
                            <div class="col-lg-4 col-md-8 col-sm-12 text-center">
                                <h5>Hora de Término</h5>
                                <p ><?php echo $evento->hora_termino; ?></p>
                            </div>
                            <div class="col-lg-4 col-md-8 col-sm-12 text-center">
                                <h5>Local</h5>
                                <p ><?php echo $evento->local; ?></p>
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