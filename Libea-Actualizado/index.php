<?php 
include "autoload.php"; 
$buscaEventos = utils::buscaEventos(1," order by id desc",10);
$buscaCursos = utils::buscaCursos(1,"",10);
$buscaTestemunhos = utils::buscaTestemunho(1,"",10);
$buscaNoticias = utils::buscaNoticias(1,"",10);
?>

<?php include "head.php"; ?>
 <!-- Content -->

 <style>
	.descricao-evento {
    height: 100px; /* altura máxima da descrição */
    overflow-y: hidden; /* adiciona uma barra de rolagem se o texto for maior que a altura */
}


/*CSS para ajustar a imagem do curso */

.action-box img {
    width: 100%;
    height: 250px; /* ou outro valor que achar melhor */
    object-fit: cover;
}


/* Texto -->*/

.info-bx p {
    height: 80px; /* Altura fixa para a descrição */
    overflow: hidden; /* Esconde o que passar do limite */
    text-overflow: ellipsis; /* Adiciona "..." no final */
    display: -webkit-box;
    -webkit-box-orient: vertical;
}
</style>




 <div class="page-content bg-white">
        <!-- Main Slider -->
        <div class="rev-slider">
			<div id="rev_slider_486_1_wrapper" class="rev_slider_wrapper fullwidthbanner-container" data-alias="news-gallery36" data-source="gallery" style="margin:0px auto;background-color:#ffffff;padding:0px;margin-top:0px;margin-bottom:0px;">
				<!-- START REVOLUTION SLIDER 5.3.0.2 fullwidth mode -->
				<div id="rev_slider_486_1" class="rev_slider fullwidthabanner" style="display:none;" data-version="5.3.0.2">
					<ul>	<!-- SLIDE  -->
						<li data-index="rs-100" 
						data-transition="parallaxvertical" 
						data-slotamount="default" 
						data-hideafterloop="0" 
						data-hideslideonmobile="off" 
						data-easein="default" 
						data-easeout="default" 
						data-masterspeed="default" 
						data-thumb="error-404.html" 
						data-rotate="0" 
						data-fstransition="fade" 
						data-fsmasterspeed="1500" 
						data-fsslotamount="7" 
						data-saveperformance="off" 
						data-title="A STUDY ON HAPPINESS" 
						data-param1="" data-param2="" 
						data-param3="" data-param4="" 
						data-param5="" data-param6="" 
						data-param7="" data-param8="" 
						data-param9="" data-param10="" 
						data-description="Science says that Women are generally happier">
							<!-- MAIN IMAGE -->
							<img src="assets/images/slider/slide5.png" alt="" 
								data-bgposition="center center" 
								data-bgfit="cover" 
								data-bgrepeat="no-repeat" 
								data-bgparallax="10" 
								class="rev-slidebg" 
								data-no-retina />
								
							<!-- LAYER NR. 1 -->
							<div class="tp-caption tp-shape tp-shapewrapper " 
								id="slide-100-layer-1" 
								data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
								data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
								data-width="full"
								data-height="full"
								data-whitespace="nowrap"
								data-type="shape" 
								data-basealign="slide" 
								data-responsive_offset="off" 
								data-responsive="off"
								data-frames='[{"from":"opacity:0;","speed":1,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},{"delay":"wait","speed":1,"to":"opacity:0;","ease":"Power4.easeOut"}]'
								data-textAlign="['left','left','left','left']"
								data-paddingtop="[0,0,0,0]"
								data-paddingright="[0,0,0,0]"
								data-paddingbottom="[0,0,0,0]"
								data-paddingleft="[0,0,0,0]"
								style="z-index: 5;background-color:rgba(2, 0, 11, 0.80);border-color:rgba(0, 0, 0, 0);border-width:0px;"> </div>	
							<!-- LAYER NR. 2 -->
							<div class="tp-caption Newspaper-Title   tp-resizeme" 
								id="slide-100-layer-2" 
								data-x="['center','center','center','center']" 
								data-hoffset="['0','0','0','0']" 
								data-y="['top','top','top','top']" 
								data-voffset="['250','250','250','240']" 
								data-fontsize="['50','50','50','30']"
								data-lineheight="['55','55','55','35']"
								data-width="full"
								data-height="none"
								data-whitespace="normal"
								data-type="text" 
								data-responsive_offset="on" 
								data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
								data-textAlign="['center','center','center','center']"
								data-paddingtop="[0,0,0,0]"
								data-paddingright="[0,0,0,0]"
								data-paddingbottom="[10,10,10,10]"
								data-paddingleft="[0,0,0,0]"
								style="z-index: 6; font-family:rubik; font-weight:700; text-align:center; white-space: normal;">
								Bem-vindo ao Instituto Médio Politécnico Lionídio & Beatriz – LIBEA
								<br><br>
								<h3 style="color: #fff;">NOSSOS CURSOS</h3>
							</div>

							<!-- LAYER NR. 3 -->
							<div class="tp-caption Newspaper-Subtitle   tp-resizeme" 
								id="slide-100-layer-3" 
								data-x="['center','center','center','center']" 
								data-hoffset="['0','0','0','0']" 
								data-y="['top','top','top','top']" 
								data-voffset="['210','210','210','210']" 
								data-width="none"
								data-height="none"
								data-whitespace="nowrap"
								data-type="text" 
								data-responsive_offset="on"
								data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
								data-textAlign="['left','left','left','left']"
								data-paddingtop="[0,0,0,0]"
								data-paddingright="[0,0,0,0]"
								data-paddingbottom="[0,0,0,0]"
								data-paddingleft="[0,0,0,0]"
								style="z-index: 7; white-space: nowrap; color:#fff; font-family:rubik; font-size:18px; font-weight:400;">
									Formar para Trasnformar
							</div>

		
						</li>
						<li data-index="rs-200" 
						data-transition="parallaxvertical" 
						data-slotamount="default" 
						data-hideafterloop="0" 
						data-hideslideonmobile="off" 
						data-easein="default" 
						data-easeout="default" 
						data-masterspeed="default" 
						data-thumb="assets/images/slider/slide6.png" 
						data-rotate="0" 
						data-fstransition="fade" 
						data-fsmasterspeed="1500" 
						data-fsslotamount="7" 
						data-saveperformance="off" 
						data-title="A STUDY ON HAPPINESS" 
						data-param1="" data-param2="" 
						data-param3="" data-param4="" 
						data-param5="" data-param6="" 
						data-param7="" data-param8="" 
						data-param9="" data-param10="" 
						data-description="Science says that Women are generally happier">
							<!-- MAIN IMAGE -->
							<img src="assets/images/slider/slide6.png" alt="" 
								data-bgposition="center center" 
								data-bgfit="cover" 
								data-bgrepeat="no-repeat" 
								data-bgparallax="10" 
								class="rev-slidebg" 
								data-no-retina />
								
							<!-- LAYER NR. 1 -->
							<div class="tp-caption tp-shape tp-shapewrapper " 
								id="slide-200-layer-1" 
								data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
								data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
								data-width="full"
								data-height="full"
								data-whitespace="nowrap"
								data-type="shape" 
								data-basealign="slide" 
								data-responsive_offset="off" 
								data-responsive="off"
								data-frames='[{"from":"opacity:0;","speed":1,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},{"delay":"wait","speed":1000,"to":"opacity:1;","ease":"Power4.easeOut"}]'
								data-textAlign="['left','left','left','left']"
								data-paddingtop="[0,0,0,0]"
								data-paddingright="[0,0,0,0]"
								data-paddingbottom="[0,0,0,0]"
								data-paddingleft="[0,0,0,0]"
								style="z-index: 5;background-color:rgba(2, 0, 11, 0.80);border-color:rgba(0, 0, 0, 0);border-width:0px;"> 
							</div>

							<!-- LAYER NR. 2 -->
							<div class="tp-caption Newspaper-Title   tp-resizeme" 
								id="slide-200-layer-2" 
								data-x="['center','center','center','center']" 
								data-hoffset="['0','0','0','0']" 
								data-y="['top','top','top','top']" 
								data-voffset="['250','250','250','240']" 
								data-fontsize="['50','50','50','30']"
								data-lineheight="['55','55','55','35']"
								data-width="full"
								data-height="none"
								data-whitespace="normal"
								data-type="text" 
								data-responsive_offset="on" 
								data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
								data-textAlign="['center','center','center','center']"
								data-paddingtop="[0,0,0,0]"
								data-paddingright="[0,0,0,0]"
								data-paddingbottom="[10,10,10,10]"
								data-paddingleft="[0,0,0,0]"
								style="z-index: 6; font-family:rubik; font-weight:700; text-align:center; white-space: normal;text-transform:uppercase;">
								Bem-vindo ao Instituto Médio Politécnico Lionídio & Beatriz – LIBEA
								<br><br><br>
								<h3 style="color: #fff;">NOSSOS CURSOS</h3>
							</div>
							
							<!-- LAYER NR. 3 -->
							<div class="tp-caption Newspaper-Subtitle   tp-resizeme" 
								id="slide-200-layer-3" 
								data-x="['center','center','center','center']" 
								data-hoffset="['0','0','0','0']" 
								data-y="['top','top','top','top']" 
								data-voffset="['210','210','210','210']" 
								data-width="none"
								data-height="none"
								data-whitespace="nowrap"
								data-type="text" 
								data-responsive_offset="on"
								data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
								data-textAlign="['left','left','left','left']"
								data-paddingtop="[0,0,0,0]"
								data-paddingright="[0,0,0,0]"
								data-paddingbottom="[0,0,0,0]"
								data-paddingleft="[0,0,0,0]"
								style="z-index: 7; white-space: nowrap;text-transform:uppercase; color:#fff; font-family:rubik; font-size:18px; font-weight:400;">
									Formar para Transformar
							</div>
							
							<!-- LAYER NR. 3 -->
							<div class="tp-caption Newspaper-Subtitle   tp-resizeme" 
								id="slide-200-layer-4" 
								data-x="['center','center','center','center']" 
								data-hoffset="['0','0','0','0']" 
								data-y="['top','top','top','top']" 
								data-voffset="['320','320','320','290']" 
								data-width="['800','800','700','420']"
								data-height="['100','100','100','120']"
								data-whitespace="unset"
								data-type="text" 
								data-responsive_offset="on"
								data-frames='[{"from":"y:[-100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":1500,"to":"o:1;","delay":1000,"ease":"Power3.easeInOut"},{"delay":"wait","speed":1000,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"Power3.easeInOut"}]'
								data-textAlign="['center','center','center','center']"
								data-paddingtop="[0,0,0,0]"
								data-paddingright="[0,0,0,0]"
								data-paddingbottom="[0,0,0,0]"
								data-paddingleft="[0,0,0,0]"
								style="z-index: 7; text-transform:capitalize; white-space: unset; color:#fff; font-family:rubik; font-size:18px; line-height:28px; font-weight:400;">
									 
							</div>
							
						</li>
						<!-- SLIDE  -->
					</ul>
				</div><!-- END REVOLUTION SLIDER -->  
			</div>  
		</div>  
        <!-- Main Slider -->
		<div class="content-block">
            
			<!-- NOSSOS CURSOS -->
			<div class="section-area content-inner service-info-bx">
                <div class="container">
					<div class="row">

					<?php foreach ($buscaCursos["data"] as $c): 
                    $curso = new Curso($c["id"]);

                    //Adicionar as atributos nome e foto para o curso
                   $nome = strip_tags($curso->nome);
				   
				   
					
                	?>
						<div class="col-lg-4 col-md-4 col-sm-6 mb-4">
							<div class="service-bx">
								<div class="item">
									<div class="cours-bx">
										<div class="action-box">
										<img style="max-whidt 100px; max-height: 200px; object-fit:cover;" src="./admin/<?php echo $curso->foto; ?>" class="rounded ">
											<a href="./curso?id=<?php echo $curso->id; ?>" class="btn">Ver mais</a>
										</div>
										<div class="info-bx text-center">
											<h5><a href="#"><?php echo $nome; ?></a></h5>
											<span>#formarparatransformar</span>
										</div>
										<div class="text-center p-3"><a href="./inscricao" class="btn">Inscrever-se</a></div>
					<!--Botão de se inscrever-->
										
									</div>
								</div>
							
							</div>
						</div>
						<?php endforeach; ?>
						
					</div>
				</div>
            </div>
            <!-- Our Services END -->
			
			<!-- Popular Courses -->
			<div class="section-area section-sp2 popular-courses-bx">
                <div class="container">
					<div class="row">
						<div class="col-md-12 heading-bx left">
							<h2 class="title-head">O que <span>Oferecemos?</span></h2>
							<p>Instalções de qualidade, que garantem a melhor qualidade de ensino</p>
						</div>
					</div>
					<div class="row">
					<div class="courses-carousel owl-carousel owl-btn-1 col-12 p-lr0">
						<div class="item">
							<div class="cours-bx">
								<div class="action-box">
									<img src="assets/images/our-services/lob.png" alt="">
								</div>
								<div class="info-bx text-center">
									<div class="feature-box-sm radius bg-white">
										<i class="fa fa-desktop text-primary"></i> <!-- Laboratório de Informática -->
									</div>
									<h4><a href="#">Lab. Informática</a></h4>
								</div>

							</div>
						</div>
						<div class="item">
							<div class="cours-bx">
								<div class="action-box">
									<img src="assets/images/our-services/biblioteca.png" alt="">
								</div>
								<div class="info-bx text-center">
									<div class="feature-box-sm radius bg-white">
										<i class="fa fa-book text-primary"></i> <!-- Biblioteca Livre -->
									</div>
									<h4><a href="#">Biblioteca Livre</a></h4>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="cours-bx">
								<div class="action-box">
									<img src="assets/images/our-services/hard.jpeg" alt="">
								</div>
								<div class="info-bx text-center">
									<div class="feature-box-sm radius bg-white">
										<i class="fa fa-cogs text-primary"></i> <!-- Sala de Hardware -->
									</div>
									<h4><a href="#">Sala de Hardware</a></h4>
								</div>
							</div>
						</div>
						<div class="item">
							<div class="cours-bx">
								<div class="action-box">
									<img src="assets/images/our-services/campo.jpg" alt="">
								</div>
								<div class="info-bx text-center">
									<div class="feature-box-sm radius bg-white">
										<i class="fa fa-futbol-o text-primary"></i> <!-- Campo Desportivo -->
									</div>
									<h4><a href="#">Campo Desportivo</a></h4>
								</div>
							</div>
						</div>
					</div>

					</div>
				</div>
			</div>
			<!-- Popular Courses END -->
			
			<!-- EVENTOS -->			
			<div class="section-area section-sp2">
				<div class="container">
					<div class="row">
						<div class="col-md-12 text-center heading-bx">
							<h2 class="title-head m-b0">Próximos <span>Eventos</span></h2>
							<p class="m-b0">Fique por dentro de tudo que acontece no LIBEA!</p>
						</div>
					</div>

					<div class="row">
						<div class="upcoming-event-carousel owl-carousel owl-btn-center-lr owl-btn-1 col-12 p-lr0 m-b30">
							<?php foreach ($buscaEventos["data"] as $ev): 
								$evento = new Eventos($ev["id"]);

								// Limita a descrição de forma segura para UTF-8
								$descricao = strip_tags($evento->descricao);
								$resumo = mb_strlen($descricao) > 200 ? mb_substr($descricao, 0, 200) . '...' : $descricao;
							?>
								<div class="item">
									<div class="event-bx">
										<div class="action-box">
										<img width="50" height="50" src="./admin/<?php echo $evento->foto; ?>" class="rounded " style="max-width: 600px; max-height: 400px; object-fit:cover; ">
											<a href="#" class="btn">Ler mais</a>
										</div>
										<div class="info-bx d-flex">
											<div>
												<div class="event-time">
													<div class="event-date"><?php echo date("d", strtotime($evento->data));?></div>
													<div class="event-month">
														<?php echo date("M", strtotime($evento->data));?>
													</div>
												</div>
											</div>
											<div class="event-info">
												<h4 class="event-title">
													<a href="#"><?php echo htmlspecialchars($evento->titulo); ?></a>
												</h4>
												<ul class="media-post">
													<li>
														<a href="#">
															<i class="fa fa-clock-o"></i> 
															<?php echo htmlspecialchars($evento->hora_inicio . " - " . $evento->hora_termino); ?>
														</a>
													</li>
													<li>
														<a href="#">
															<i class="fa fa-map-marker"></i> 
															<?php echo htmlspecialchars($evento->local); ?>
														</a>
													</li>
												</ul>
												<div class="descricao-evento">
													<p><?php echo htmlspecialchars($descricao); ?></p>
												</div>
											</div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

        <div class="text-center">
            <a href="./eventos" class="btn">Ver todos os eventos</a>
        </div>
    </div>
</div>			
			<!-- Testemunhos -->
			<div class="section-area section-sp2 bg-fix ovbl-dark" style="background-image:url(assets/images/background/bg1.jpg);">
                <div class="container">
					<div class="row">
						<div class="col-md-12 text-white heading-bx left">
							<h2 class="title-head text-uppercase">O que as pessoas <span>dizem</span></h2>
						</div>
					</div>
					<div class="testimonial-carousel owl-carousel owl-btn-1 col-12 p-lr0">
						<?php foreach ($buscaTestemunhos["data"] as $t):
							$testemunho = new Testemunho($t["id"]);
						?>
						<div class="item">
							<div class="testimonial-bx">
								<div class="testimonial-thumb">
									<img width="100" height="100" src="./admin/<?php echo $testemunho->foto; ?>" alt="">
								</div>
								<div class="testimonial-info">
									<h5 class="name"><?php echo $testemunho->nome_autor; ?></h5>
									<p><?php echo $testemunho->cargo;?></p>
								</div>
								<div class="testimonial-content">
									<p><?php echo $testemunho->descricao; ?></p>
								</div>
							</div>
						</div>
						<?php endforeach; ?>
						
					</div>
				</div>
			</div>
			<!-- Testimonials END -->
			
			<!-- NOTICIAS -->
			<div class="section-area section-sp2">
                <div class="container">
					<div class="row">
						<div class="col-md-12 heading-bx left">
							<h2 class="title-head">Novas <span>notícias</span></h2>
							
						</div>
					</div>
					<div class="recent-news-carousel owl-carousel owl-btn-1 col-12 p-lr0">
						
					<?php foreach ($buscaNoticias["data"] as $n):
						$noticia = new Noticias($n["id"]);
					
					?>

						<div class="item">
							<div class="recent-news">
								<div class="action-box">
									<img width="50" height="50" src="./admin/<?php echo $noticia->foto; ?>" alt="" style="max-width: 600px; max-height: 400px; object-fit:cover; ">
								</div>
								<div class="info-bx">
									<ul class="media-post">
										<li><a href="#"><i class="fa fa-calendar"></i><?php echo $noticia->data_criacao; ?></a></li>
										<li><a href="#"><i class="fa fa-user"></i><?php echo $noticia->buscaUsuario();?></a></li>
									</ul>
									<h5 class="post-title"><a href="blog-details.html"><?php echo $noticia->titulo;?></a></h5>
									<p><?php echo $noticia->descricao; ?></p>
									<div class="text-center">
										<a href="noticia.php?id=<?php echo $noticia->id; ?>" class="btn">Ver mais</a>
									</div>
								</div>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
			<!-- Recent News End -->
			
        </div>
		<!-- contact area END -->
    </div>
    <!-- Content END-->


<?php include "footer.php"; ?>