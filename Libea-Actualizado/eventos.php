<?php
include "./autoload.php";
$titulo = "Eventos";
include "./head2.php";
$buscaEventos = utils::buscaEventos(1,"",10000);
?>

<!-- Content -->
<div class="page-content bg-white">
        <!-- inner page banner -->
        <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Eventos</h1>
				 </div>
            </div>
        </div>
		<!-- Breadcrumb row -->
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="#">Home</a></li>
					<li>Eventos</li>
				</ul>
			</div>
		</div>
		<!-- Breadcrumb row END -->
        <!-- contact area -->
        <div class="content-block">
			<!-- Portfolio  -->
			<div class="section-area section-sp1 gallery-bx">
				<div class="container">
					<div class="clearfix">
						<ul id="masonry" class="ttr-gallery-listing magnific-image row">

							<?php
							foreach($buscaEventos["data"] as $e){
								$evento = new Eventos($e["id"]);
								?>
									<li class="action-card col-lg-6 col-md-6 col-sm-12 happening">
										<div class="event-bx m-b30">
											<div class="action-box">
												<img src="./admin/<?php echo $evento->foto; ?>" alt="" style="max-height: 200px; width: 100%; object-fit: cover;">
											</div>
											<div class="info-bx d-flex">
												<div>
													<div class="event-time">
														<div class="event-date">29</div>
														<div class="event-month">October</div>
													</div>
												</div>
												<div class="event-info">
													<h4 class="event-title"><a href="/evento?id=<?php echo $evento->id; ?>"><?php echo $evento->titulo; ?></a></h4>
													<ul class="media-post">
														<li><a href="./evento?id=<?php echo $evento->id; ?>"><i class="fa fa-clock-o"></i> <?php echo $evento->hora_inicio." - ".$evento->hora_termino; ?></a></li>
														<li><a href="#"><i class="fa fa-map-marker"></i> <?php echo $evento->local; ?></a></li>
													</ul>
													<p><?php echo $evento->descricao; ?></p>
												</div>
											</div>
										</div>
									</li>

								<?php
							}
							?>

							
						</ul>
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