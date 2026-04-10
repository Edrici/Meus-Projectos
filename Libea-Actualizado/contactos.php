<?php
include "./autoload.php";
$titulo = "Contactos";
include "./head2.php";
?>

<!-- Content -->
<div class="page-content bg-white">
        <!-- inner page banner -->
        <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.png);">
            <div class="container">
                <div class="page-banner-entry">
                    <h1 class="text-white">Fale connosco</h1>
				 </div>
            </div>
        </div>
		<!-- Breadcrumb row -->
		<div class="breadcrumb-row">
			<div class="container">
				<ul class="list-inline">
					<li><a href="#">Início</a></li>
					<li>Contactos</li>
				</ul>
			</div>
		</div>
		<!-- Breadcrumb row END -->
	
        <!-- inner page banner -->
        <div class="page-banner contact-page section-sp2">
            <div class="container">
                <div class="row">
					<div class="col-lg-5 col-md-5 m-b30">
						<div class="bg-primary text-white contact-info-bx">
							<h2 class="m-b10 title-head">Nossos <span>Contactos</span></h2>
							
							<div class="widget widget_getintuch">	
								<ul>
									<li><i class="ti-location-pin"></i> <span class="font-weigth-99">ANGOLA</span> -Luanda, província de Luanda, Bnefica -Cabolombo, por detrás do AngoMarte</li>
									<li><i class="ti-mobile"></i>+244 939 768 386 (atendimento das 07h às 15h)</li>
									<li><i class="ti-email"></i>info@libea.it.co</li>
								</ul>
							</div>
							<h5 class="m-t0 m-b20">Segue-nos nas redes sociais</h5>
							<ul class="list-inline contact-social-bx">
								<li><a href="#" class="btn outline radius-xl m-2"><i class="fa fa-facebook"></i></a></li>
								<li><a href="#" class="btn outline radius-xl m-2"><i class="fa fa-linkedin"></i></a></li>
								<li><a href="#" class="btn outline radius-xl m-2"><i class="fa fa-google-plus"></i></a></li>
							</ul>
						</div>
					</div>
					<div class="col-lg-7 col-md-7">
						<form class="contact-bx ajax-form" action="enviarMensagem.php" method="POST">
						<div class="ajax-message"></div>
							<div class="heading-bx left">
								<h2 class="title-head">Envie a sua <span>Mensagem</span></h2>
								
							</div>
							<div class="row placeani">
								<div class="col-lg-6">
									<div class="form-group">
										<div class="input-group">
											<label>Seu nome</label>
											<input name="name" type="text" required class="form-control valid-character">
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<div class="input-group"> 
											<label>Seu email</label>
											<input name="email" type="email" class="form-control" required >
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<div class="input-group">
											<label>Telefone</label>
											<input name="phone" type="text" required class="form-control int-value">
										</div>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<div class="input-group">
											<label>Assunto</label>
											<input name="subject" type="text" required class="form-control">
										</div>
									</div>
								</div>
								<div class="col-lg-12">
									<div class="form-group">
										<div class="input-group">
											<label>Escreva sua mensagem</label>
											<textarea name="message" rows="4" class="form-control" required ></textarea>
										</div>
									</div>
								</div>
								<div class="col-lg-12">
									<div class="form-group">
										<div class="input-group">
											<div class="g-recaptcha" data-sitekey="6Lf2gYwUAAAAAJLxwnZTvpJqbYFWqVyzE-8BWhVe" data-callback="verifyRecaptchaCallback" data-expired-callback="expiredRecaptchaCallback"></div>
											
										</div>
									</div>
								</div>
								<div class="col-lg-12">
									<button name="submit" type="submit" value="Submit" class="btn button-md"> enviar mensagem</button>
								</div>
							</div>
						</form>
					</div>
				</div>
            </div>
		</div>
        <!-- inner page banner END -->
    </div>
    <!-- Content END-->

<?php 
include "./footer.php";
?>