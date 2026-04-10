<?php
include "./autoload.php";
$titulo = "Noticias";
include "./head2.php";
$buscaNoticias = utils::buscaNoticias(1,"",10000);
?>

<!-- Inner Content Box ==== -->
<div class="page-content bg-white">
        <!-- Page Heading Box ==== -->
        <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Noticias</h1>
				 </div>
            </div>
        </div>
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="#">Inicio</a></li>
					<li>Noticias</li>
				</ul>
			</div>
		</div>
		<!-- Page Heading Box END ==== -->
		<!-- Page Content Box ==== -->
        <div class="content-block">
			<!-- Blog Grid ==== -->
			<div class="section-area section-sp1">
				<div class="container">
					<div class="ttr-blog-grid-3 row" id="masonry">

					<?php
							foreach($buscaNoticias["data"] as $n){
								$noticia = new Noticias($n["id"]);
								?>
						<div class="post action-card col-lg-4 col-md-6 col-sm-12 col-xs-12 m-b40">
							<div class="recent-news">
								<div class="action-box">
									<img src="./admin/<?php echo $noticia->foto ?>" alt="">
								</div>
								<div class="info-bx">
									<ul class="media-post">
										<li><a href="#"><i class="fa fa-calendar"></i><?php echo $noticia->data_criacao ?></a></li>
										<li><a href="#"><i class="fa fa-user"></i><?php echo $noticia->buscaUsuario(); ?></a></li>
									</ul>
									<h5 class="post-title"><a href="noticia.php?id=<?php echo $noticia->id; ?>"><?php echo $noticia->titulo ?></a></h5>
									<p><?php echo $noticia->descricao ?></p>
									<ul class="post-meta">
										<li><a href="noticia.php?id=<?php echo $noticia->id; ?>"> Ver mais</a></li>
										
									</ul>
								</div>
							</div>
						</div>

							<?php
							}
							?>
					</div>
					<!-- Pagination ==== -->
					<div class="pagination-bx rounded-sm gray clearfix">
						<ul class="pagination">
							<li class="previous"><a href="#"><i class="ti-arrow-left"></i> Prev</a></li>
							<li class="active"><a href="#">1</a></li>
							<li><a href="#">2</a></li>
							<li><a href="#">3</a></li>
							<li class="next"><a href="#">Next <i class="ti-arrow-right"></i></a></li>
						</ul>
					</div>
					<!-- Pagination END ==== -->
				</div>
			</div>
			<!-- Blog Grid END ==== -->
        </div>
		<!-- Page Content Box END ==== -->
    </div>
    <!-- Page Content Box END ==== -->

<?php 
include "./footer.php";
?>