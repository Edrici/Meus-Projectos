<?php
include "./autoload.php";
$id = $_GET["id"] ?? null;
if($id == null){
	header("Location: ./cursos.php");
	exit;
}

$curso = new Curso($id);
$titulo = "Curso - ".$curso->nome;
include "./head2.php";



$curso->grelha_curricular = [
    '10ª Classe' => [
        ['nome' => 'Matemática', 'carga_horaria' => 120],
        ['nome' => 'Português', 'carga_horaria' => 100],
    ],
    '11ª Classe' => [
        ['nome' => 'Física', 'carga_horaria' => 110],
        ['nome' => 'Química', 'carga_horaria' => 90],
    ]
];

?>




<!-- Content -->
<div class="page-content bg-white">
        <!-- inner page banner -->
        <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner4.jpg);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Detalhes do Curso - <?php echo $curso->nome; ?></h1>
				 </div>
            </div>
        </div>
		<!-- Breadcrumb row -->
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="#">Página Inicial</a></li>
					<li>Detalhes do Curso - <?php echo $curso->nome; ?></li>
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
									<a href="#"><img src="./admin/<?php echo $curso->foto; ?>" alt=""></a>
								</div>
								<div class="ttr-post-info">
									<div class="ttr-post-title ">
										<h2 class="post-title"><?php echo $curso->nome; ?></h2>
									</div>
									<div class="ttr-post-text">
										<p> <?php echo $curso->descricao; ?> </p>
									</div>
								</div>
							</div>
							
							<div class="m-b30" id="curriculum">
								<h4>Grelha Curricular</h4>
								 <?php
									$nome = $curso->nome;
									if ($nome == "Informática de Gestão") {
										echo '<a href="pdfs/informatica.pdf" class="btn btn-primary" target="_blank">
												Baixar Grelha Curricular (PDF)
											</a>';
											include "./perfil/informatica.php";
									} elseif ($nome == "Gestão de Empresas") {
										echo '<a href="pdfs/Empresas.pdf" class="btn btn-primary" target="_blank">
												Baixar Grelha Curricular (PDF)
											</a>';
											include "./perfil/gestaoEmpresas.php";
									} else {
										echo '<a href="pdfs/contabilidade.pdf" class="btn btn-primary" target="_blank">
												Baixar Grelha Curricular (PDF)
											</a>';
											include "./perfil/contabilidade.php";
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