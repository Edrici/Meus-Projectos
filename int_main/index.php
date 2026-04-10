<?php
include 'head.php';
?>


<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

	<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light site-navbar-target" id="ftco-navbar">
		<div class="container">
			<a class="navbar-brand" href="./">IntMain<span>.</span></a>
			<button class="navbar-toggler js-fh5co-nav-toggle fh5co-nav-toggle" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="oi oi-menu"></span> Menu
			</button>

			<div class="collapse navbar-collapse" id="ftco-nav">
				<ul class="navbar-nav nav ml-auto">
					<li class="nav-item"><a href="#home-section" class="nav-link"><span>Início</span></a></li>
					<li class="nav-item"><a href="#about-section" class="nav-link"><span>Sobre</span></a></li>
					<li class="nav-item"><a href="#skills-section" class="nav-link"><span>Competências</span></a></li>
					<li class="nav-item"><a href="#services-section" class="nav-link"><span>Serviços</span></a></li>
					<li class="nav-item"><a href="#projects-section" class="nav-link"><span>Projectos</span></a></li>
					<li class="nav-item"><a href="#contact-section" class="nav-link"><span>Contactos</span></a></li>
					<li class="nav-item" style=" margin-left: 4.9cm; margin-right: -2.5cm; margin-top: -0.4cm;"><a href="./admin/login.php" target="_blank" class="nav-link" style="font-weight: normal;">Entrar</a> </li>

				</ul>
			</div>
		</div>
	</nav>
	<section id="home-section" class="hero">
		<div class="home-slider owl-carousel">
			<div class="slider-item">
				<div class="overlay"></div>
				<div class="container-fluid px-md-0">
					<div class="row d-md-flex no-gutters slider-text align-items-end justify-content-end" data-scrollax-parent="true">
						<div class="one-third order-md-last img" style="background-image:url('assets/images/intmain3.jpeg');">
							<div class="overlay"></div>
							<div class="overlay-1"></div>
						</div>
						<div class="one-forth d-flex  align-items-center ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
							<div class="text">
								<span class="subheading">Olá! Aqui é a IntMain</span>
								<h1 class="mb-4 mt-3">Desenvolvimento de <span>Softwares</span>, Suporte Técnico &amp; Mídias Sociais</h1>
								<p><a href="https://wa.me/244957962805" target="_blank" class="btn btn-primary">Contactar</a> <a href="download_portfolioPDF.php" download class="btn btn-primary">Baixar Portfólio</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="slider-item">
				<div class="overlay"></div>
				<div class="container-fluid px-md-0">
					<div class="row d-flex no-gutters slider-text align-items-end justify-content-end" data-scrollax-parent="true">
						<div class="one-third order-md-last img" style="background-image:url('assets/images/intmain2.jpeg');">
							<div class="overlay"></div>
							<div class="overlay-1"></div>
						</div>
						<div class="one-forth d-flex align-items-center ftco-animate" data-scrollax=" properties: { translateY: '70%' }">
							<div class="text">
								<span class="subheading">Soluções tecnológicas que elevam sua Marca</span>
								<h1 class="mb-4 mt-3">Somos a <span>IntMain</span> e impulsionamos inovação com precisão.</h1>
								<p><a href="https://wa.me/244957962805
								" target="_blank" class="btn btn-primary">Contactar</a> 
								<a href="download_portfolioPDF.php" download class="btn btn-primary ">Baixar Portfólio</a></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-counter img bg-light" id="section-counter">
		<div class="container">
			<div class="row">
				<div class="col-md-3 justify-content-center counter-wrap ftco-animate">
					<div class="block-18 d-flex">
						<div class="icon d-flex justify-content-center align-items-center">
							<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-collection-fill" viewBox="0 0 16 16" style="color: #fff";>
							<path d="M0 13a1.5 1.5 0 0 0 1.5 1.5h13A1.5 1.5 0 0 0 16 13V6a1.5 1.5 0 0 0-1.5-1.5h-13A1.5 1.5 0 0 0 0 6zM2 3a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 0-1h-11A.5.5 0 0 0 2 3m2-2a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 0-1h-7A.5.5 0 0 0 4 1"/>
							</svg>
						</div>
						<div class="text">
							<strong class="number has-plus" data-number="33">0</strong>
							<span>Projectos Feitos</span>
						</div>
					</div>
				</div>

				<div class="col-md-3 justify-content-center counter-wrap ftco-animate">
					<div class="block-18 d-flex">
						<div class="icon d-flex justify-content-center align-items-center">
							<svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" fill="currentColor" class="bi bi-person-fill-check" viewBox="0 0 16 16" style="color: #fff";>
							<path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
							<path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
							</svg>
						</div>
						<div class="text">
							<strong class="number has-plus" data-number="33">0</strong>
							<span>Clientes Satisfeitos</span> 
						</div>
					</div>
				</div>

				<div class="col-md-3 justify-content-center counter-wrap ftco-animate">
					<div class="block-18 d-flex">
						<div class="icon d-flex justify-content-center align-items-center">
							<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-alarm-fill" viewBox="0 0 16 16" style="color: #fff";>
							<path d="M6 .5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1H9v1.07a7.001 7.001 0 0 1 3.274 12.474l.601.602a.5.5 0 0 1-.707.708l-.746-.746A6.97 6.97 0 0 1 8 16a6.97 6.97 0 0 1-3.422-.892l-.746.746a.5.5 0 0 1-.707-.708l.602-.602A7.001 7.001 0 0 1 7 2.07V1h-.5A.5.5 0 0 1 6 .5m2.5 5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9zM.86 5.387A2.5 2.5 0 1 1 4.387 1.86 8.04 8.04 0 0 0 .86 5.387M11.613 1.86a2.5 2.5 0 1 1 3.527 3.527 8.04 8.04 0 0 0-3.527-3.527"/>
							</svg>
						</div>
						<div class="text">
							<strong class="number" data-number="16">0</strong>
							<span>Horas de trabalho</span>
						</div>
					</div>
				</div>

				<div class="col-md-3 justify-content-center counter-wrap ftco-animate">
					<div class="block-18 d-flex">
						<div class="icon d-flex justify-content-center align-items-center">
							<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-reception-4" viewBox="0 0 16 16" style="color: #fff";>
							<path d="M0 11.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5zm4-3a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5v11a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5z"/>
							</svg>
						</div>
						<div class="text">
							<strong class="number has-plus" data-number="3">0</strong>
							<span>Anos de actuação no mercado</span>		
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-about ftco-section ftco-no-pt ftco-no-pb" id="about-section">
		<div class="container">
			<div class="row d-flex no-gutters">
				<div class="col-md-6 col-lg-5 d-flex">
					<div class="img-about img d-flex align-items-stretch">
						<div class="overlay"></div>
						<div class="img d-flex align-self-stretch align-items-center" style="background-image:url(assets/images/intmain1.jpeg);">
						</div>
					</div>
				</div>
				<div class="col-md-6 col-lg-7 pl-md-4 pl-lg-5 py-5">
					<div class="py-md-5">
						<div class="row justify-content-start pb-3">
							<div class="col-md-12 heading-section ftco-animate">
								<h2 class="mb-4" style="font-size: 34px; text-transform: capitalize;">Sobre a IntMain</h2>
								<p style="text-align: justify; color: #000;">A IntMain é uma empresa de tecnologia que transforma necessidades em soluções inteligentes. Desenvolvemos páginas e sistemas profissionais <span>(web e desktop)</span>, oferecemos suporte técnico especializado, criamos estratégias de gestão de mídias sociais e design gráfico que fortalecem marcas, além de disponibilizar aulas de reforço <span>presenciais e online</span>.
								Com precisão, inovação e foco em resultados, elevamos o desempenho digital e operacional de empresas e particulares.</p>

								<ul class="about-info mt-4 px-md-0 px-2">
									<li class="d-flex"><span>Data de criação:</span> <span  class="value">----------</span></li>
									<li class="d-flex"><span>Endereço:</span> <span class="value">Angola-Luanda, Município da Samba</span></li>
									<li class="d-flex"><span>NIF:</span> <span class="value">---------</span></li>
									<li class="d-flex"><span>E-mail:</span> <span class="value">intmainsolution@hotmail.com</span></li>
									<li class="d-flex"><span>Contacto: </span> <span class="value">+244 9** *** *** / 9** *** ***</span></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<section class="ftco-section bg-light" id="skills-section">
		<div class="container">
			<div class="row justify-content-center pb-5">
				<div class="col-md-12 heading-section text-center ftco-animate">
					<span class="subheading" style="color: #0457AE;">Competências</span>
					<h2 class="mb-4">Competências da Equipe</h2>
					<p class="color3">A nossa equipa combina conhecimento técnico, experiência prática e excelência profissional para entregar resultados que superam expectativas.</p>
				</div>
			</div>
			<div class="row progress-circle mb-5">
				<div class="col-lg-4 mb-4">
					<div class="bg-white rounded-lg shadow p-4">
						<h2 class="h5 font-weight-bold text-center mb-4" style="color: #0457AE;">BOOTSTRAP</h2>

						<!-- Progress bar 1 -->
						<div class="progress mx-auto" data-value='75'>
							<span class="progress-left">
								<span class="progress-bar border-primary"></span>
							</span>
							<span class="progress-right">
								<span class="progress-bar border-primary"></span>
							</span>
							<div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center">
								<div class="h2 font-weight-bold text-primary-custom" style="color: #0457AE;">75<sup class="small">%</sup></div>
							</div>
						</div>
						<!-- END -->

						<!-- Demo info -->
						<div class="row text-center mt-4">
							<div class="col-6 border-right">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">75%</div><span class="small text-gray" style="color: #0457AE;">Experiência</span>
							</div>
							<div class="col-6">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">25%</div><span class="small text-gray" style="color: #0457AE;">Evolução contínua</span>
							</div>
						</div>
						<!-- END -->
					</div>
				</div>

				<div class="col-lg-4 mb-4">
					<div class="bg-white rounded-lg shadow p-4">
						<h2 class="h5 font-weight-bold text-center mb-4" style=" color: #0457AE;">PHP</h2>

						<!-- Progress bar 1 -->
						<div class="progress mx-auto" data-value='70'>
							<span class="progress-left">
								<span class="progress-bar border-primary"></span>
							</span>
							<span class="progress-right">
								<span class="progress-bar border-primary"></span>
							</span>
							<div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center">
								<div class="h2 font-weight-bold" style="color: #0457AE;">70<sup class="small" style="color: #0457AE;">%</sup></div>
							</div>
						</div>
						<!-- END -->

						<!-- Demo info -->
						<div class="row text-center mt-4">
							<div class="col-6 border-right">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">70%</div><span class="small text-gray" style="color: #0457AE;">Experiência</span>
							</div>
							<div class="col-6">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">30%</div><span class="small text-gray" style="color: #0457AE;">Evolução contínua</span>
							</div>
						</div>
						<!-- END -->
					</div>
				</div>

				<div class="col-lg-4 mb-4">
					<div class="bg-white rounded-lg shadow p-4">
						<h2 class="h5 font-weight-bold text-center mb-4" style="color: #0457AE;">C#</h2>

						<!-- Progress bar 1 -->
						<div class="progress mx-auto" data-value='80'>
							<span class="progress-left">
								<span class="progress-bar border-primary"></span>
							</span>
							<span class="progress-right">
								<span class="progress-bar border-primary"></span>
							</span>
							<div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center">
								<div class="h2 font-weight-bold" style="color: #0457AE;">80<sup class="small" style="color: #0457AE;">%</sup></div>
							</div>
						</div>
						<!-- END -->

						<!-- Demo info -->
						<div class="row text-center mt-4">
							<div class="col-6 border-right">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">80%</div><span class="small text-gray" style="color: #0457AE;">Experiência</span>
							</div>
							<div class="col-6">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">20%</div><span class="small text-gray" style="color: #0457AE;">Evolução contínua</span>
							</div>
						</div>
						<!-- END -->
					</div>
				</div>

				<div class="col-lg-4 mb-4">
					<div class="bg-white rounded-lg shadow p-4">
						<h2 class="h5 font-weight-bold text-center mb-4" style="color: #0457AE;">DESIGN GRÁFICO</h2>

						<!-- Progress bar 1 -->
						<div class="progress mx-auto" data-value='92'>
							<span class="progress-left">
								<span class="progress-bar border-primary"></span>
							</span>
							<span class="progress-right">
								<span class="progress-bar border-primary"></span>
							</span>
							<div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center">
								<div class="h2 font-weight-bold" style="color: #0457AE;">92<sup class="small" style="color: #0457AE;">%</sup></div>
							</div>
						</div>
						<!-- END -->

						<!-- Demo info -->
						<div class="row text-center mt-4">
							<div class="col-6 border-right">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">92%</div><span class="small text-gray" style="color: #0457AE;">Experiência</span>
							</div>
							<div class="col-6">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">18%</div><span class="small text-gray" style="color: #0457AE;">Evolução contínua</span>
							</div>
						</div>
						<!-- END -->
					</div>
				</div>

				<div class="col-lg-4 mb-4">
					<div class="bg-white rounded-lg shadow p-4">
						<h2 class="h5 font-weight-bold text-center mb-4" style="color: #0457AE;">SUPORTE TÉCNICO</h2>

						<!-- Progress bar 1 -->
						<div class="progress mx-auto" data-value='90'>
							<span class="progress-left">
								<span class="progress-bar border-primary"></span>
							</span>
							<span class="progress-right">
								<span class="progress-bar border-primary"></span>
							</span>
							<div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center">
								<div class="h2 font-weight-bold" style="color: #0457AE;">90<sup class="small" style="color: #0457AE;">%</sup></div>
							</div>
						</div>
						<!-- END -->

						<!-- Demo info -->
						<div class="row text-center mt-4">
							<div class="col-6 border-right">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">90%</div><span class="small text-gray" style="color: #0457AE;">Experiência</span>
							</div>
							<div class="col-6">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">10%</div><span class="small text-gray" style="color: #0457AE;">Evolução contínua</span>
							</div>
						</div>
						<!-- END -->
					</div>
				</div>

				<div class="col-lg-4 mb-4">
					<div class="bg-white rounded-lg shadow p-4">
						<h2 class="h5 font-weight-bold text-center mb-4" style="color: #0457AE;">GESTÃO DE MÍDIAS</h2>

						<!-- Progress bar 1 -->
						<div class="progress mx-auto" data-value='82'>
							<span class="progress-left">
								<span class="progress-bar border-primary"></span>
							</span>
							<span class="progress-right">
								<span class="progress-bar border-primary"></span>
							</span>
							<div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center">
								<div class="h2 font-weight-bold" style="color: #0457AE;">82<sup class="small" style="color: #0457AE;">%</sup></div>
							</div>
						</div>
						<!-- END -->

						<!-- Demo info -->
						<div class="row text-center mt-4">
							<div class="col-6 border-right">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">82%</div><span class="small text-gray" style="color: #0457AE;">Experiência</span>
							</div>
							<div class="col-6">
								<div class="h4 font-weight-bold mb-0" style="color: #0457AE;">18%</div><span class="small text-gray" style="color: #0457AE;">Evolução contínua</span>
							</div>
						</div>
						<!-- END -->
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-section" id="services-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-12 heading-section text-center ftco-animate mb-5">
					<span class="subheading" style="color: #049BA7;">Somos altamente capacitados</span>
					<h2 class="mb-4">Entregamos soluções inovadoras que impulsionam resultados reais</h2>
					<p class="color3">Na IntMain, transformamos desafios tecnológicos em soluções eficazes, oferecendo serviços de qualidade que fortalecem empresas e promovem crescimento sustentável.</p>
				</div> 
			</div>

			<div class="row">
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-listening"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">Suporte Técnico</h3>
							<p>Atendimento técnico especializado para diagnóstico, prevenção e resolução de problemas informáticos, garantindo estabilidade, segurança e continuidade das suas operações.</p>
						</div>
					</div> 
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon shadow d-flex align-items-center justify-content-center"><span class="flaticon-computer"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">Manutenção e Reparação de Computadores</h3>
							<p>Serviços completos de manutenção preventiva e corretiva, otimização de desempenho, remoção de falhas e prolongamento da vida útil dos equipamentos.</p>
						</div>
					</div> 
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon shadow d-flex align-items-center justify-content-center"><span class="flaticon-web-programming"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">Desenvolvimento Web</h3>
							<p>Criação de aplicações e websites modernos, responsivos e funcionais, alinhados às necessidades do negócio, com foco em desempenho, usabilidade e presença digital profissional.</p>
						</div>
					</div> 
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon shadow d-flex align-items-center justify-content-center"><span class="flaticon-suitcase"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">Reforço Educacional</h3>
							<p>Apoio educacional personalizado, com foco no fortalecimento do conhecimento, desenvolvimento de competências e melhoria do desempenho académico.</p>
						</div>
					</div> 
				</div>
			</div>

			<div class="row">
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon shadow d-flex align-items-center justify-content-center"><span class="flaticon-advertising"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">Gerenciamento de Mídias Sociais</h3>
							<p>Planeamento, criação e gestão estratégica de conteúdos digitais para fortalecer a presença online, aumentar o alcance e engajar o público-alvo.</p>
						</div>
					</div> 
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon shadow d-flex align-items-center justify-content-center"><span class="flaticon-app-development"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">Desenvolvimento Desktop</h3>
							<p>Desenvolvimento de aplicações desktop eficientes, seguras e adaptadas à realidade do cliente, otimizando processos e aumentando a produtividade.</p>
						</div>
					</div> 
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon shadow d-flex align-items-center justify-content-center"><span class="flaticon-vector"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">Design Gráfico</h3>
							<p>Criação de identidades visuais e materiais gráficos profissionais, transmitindo credibilidade, criatividade e impacto visual para marcas e projetos.</p>
						</div>
					</div> 
				</div>
				<div class="col-md-6 col-lg-3">
					<div class="media block-6 services d-block bg-white rounded-lg shadow ftco-animate">
						<div class="icon shadow d-flex align-items-center justify-content-center"><span class="flaticon-zoom"></span></div>
						<div class="media-body">
							<h3 class="heading mb-3">E Muito Mais...</h3>
							<p>Aproveite nossas soluções tecnológicas completas, projetadas para resolver desafios e optimizar a eficiência do seu negócio.</p>
						</div>
					</div> 
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-hireme">
		<div class="container">
			<div class="row justify-content-between">
				<div class="col-md-8 col-lg-8 d-flex align-items-center">
					<div class="w-100 py-4">
						<h2>Tens um Projecto em mente?</h2>
						<p>Na IntMain, transformamos ideias em soluções tecnológicas reais, desenvolvendo sistemas, páginas web e estratégias digitais que impulsionam o seu negócio.</p>
						<p class="mb-0"><a href="https://wa.me/244957962805" target="_blank" class="btn btn-white py-3 px-4">Contactar</a></p>
					</div>
				</div>
				<div class="col-md-4 col-lg-4 d-flex align-items-end">
					<img src="./assets/images/author.png" class="img-fluid" alt="">
				</div>
			</div>
		</div>
	</section>

	<!--  Nossos Projectos Início -->
	<section class="ftco-section ftco-project" id="projects-section">
		<div class="container-fluid px-md-4">
			<div class="row justify-content-center pb-5">
				<div class="col-md-12 heading-section text-center ftco-animate">
					<span class="subheading" style="color: #0457AE;">Conquistas</span>
					<h2 class="mb-4">Nossos Projectos</h2>
					<p class="color3">Combinamos conhecimento técnico e criatividade para criar projetos tecnológicos de impacto, garantindo qualidade, eficiência e satisfação dos nossos clientes.</p>
				</div>
			</div>
			<?php
				$projectos = array_values($buscaProjectos["data"]);
				$projectos = array_slice($projectos, 0, 8);

			?>
			<div class="row">
				<?php for ($i = 0; $i < 8; $i++): ?>
					<div class="col-md-3">
						<?php if (isset($projectos[$i])): 
							$pr = $projectos[$i];
							$projecto = new Projecto($pr["id"]);
							$projecto->setImagem($pr["imagem"]);
						?>
							<div class="project img shadow ftco-animate d-flex justify-content-center align-items-center"
								style="background-image: url(<?php echo $projecto->getImagemUrl(); ?>);">
								<div class="overlay"></div>
								<div class="text text-center p-4">
									<h3>
										<a href="#">
											intmain &amp; <?= htmlspecialchars($projecto->titulo ?? '', ENT_QUOTES, 'UTF-8'); ?>
										</a>
									</h3>
									<span>
										<?= htmlspecialchars($projecto->categoria ?? '', ENT_QUOTES, 'UTF-8'); ?>
									</span>
								</div>
							</div>
						<?php else: ?>
							<!-- slot vazio (opcional) -->
							<div class="project img shadow d-flex align-items-center justify-content-center">
								<span class="text-muted">Em breve</span>
							</div>
						<?php endif; ?>
					</div>
				<?php endfor; ?>
			</div>

		</div>
	</section>
	<!-- Nossos Projectos Fim -->

	<section class="ftco-section testimony-section bg-primary">
		<div class="container">
			<div class="row justify-content-center pb-5">
				<div class="col-md-12 heading-section heading-section-white text-center ftco-animate">
					<span class="subheading">Depoimentos</span>
					<h2 class="mb-4">Depoimentos de Clientes</h2>
					<p>Clientes reais, resultados comprovados e relações construídas com base na confiança.</p>
				</div>
			</div>
			<div class="row ftco-animate">
				<div class="col-md-12">
					<div class="carousel-testimony owl-carousel">
						<?php 
						if (!empty($buscaTestemunhos["data"])) {
							foreach($buscaTestemunhos["data"] as $testemunho):
						?>
						<div class="item">
							<div class="testimony-wrap py-4">
								<div class="text">
									<span class="fa fa-quote-left"></span>
									<p class="mb-4 pl-5"><?php echo htmlspecialchars($testemunho['descricao'] ?? '', ENT_QUOTES, 'utf-8') ?></p>
									<div class="d-flex align-items-center">
										<?php
											$rawFoto = $testemunho['foto'] ?? '';
											$foto = htmlspecialchars($rawFoto, ENT_QUOTES, 'UTF-8');
											$fotoUrl = '';

											if (empty($rawFoto)) {
												$fotoUrl = './admin/uploads/default.jpg';
											} elseif (stripos($rawFoto, 'http://') === 0 || stripos($rawFoto, 'https://') === 0) {
												$fotoUrl = $foto;
											} elseif (strpos($rawFoto, './admin/uploads/') === 0) {
												$fotoUrl = $foto;
											} elseif (strpos($rawFoto, 'admin/uploads/') === 0) {
												$fotoUrl = './' . $foto;
											} elseif (strpos($rawFoto, 'uploads/') === 0) {
												// stored as uploads/fotos/..., make it ./admin/uploads/...
												$fotoUrl = './admin/' . $foto;
											} elseif (strpos($rawFoto, 'fotos/') === 0) {
												// stored as fotos/testemunhos/..., make it ./admin/uploads/fotos/...
												$fotoUrl = './admin/uploads/' . $foto;
											} else {
												$fotoUrl = './admin/uploads/' . $foto;
											}
										?>
										<div class="user-img" style="background-image: url('<?php echo $fotoUrl; ?>')"></div>
										<div class="pl-3">
											<p class="name"><?php echo htmlspecialchars($testemunho['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
											<span class="position"><?php echo htmlspecialchars($testemunho['funcao'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php 
							endforeach;
						} else {
						?>
						<div class="item">
							<div class="testimony-wrap py-4">
								<div class="text">
									<span class="fa fa-quote-left"></span>
									<p class="mb-4 pl-5">Nenhum testemunho disponível no momento.</p>
								</div>
							</div>
						</div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-section contact-section ftco-no-pb" id="contact-section">
		<div class="container">
			<div class="row justify-content-center mb-5 pb-3">
				<div class="col-md-7 heading-section text-center ftco-animate">
					<span class="subheading">Entre em Contacto</span>
					<h2 class="mb-4">Pronto Para Levar o Seu Negócio ao Próximo Nível?</h2>
					<p class="color3">Desenvolvemos soluções tecnológicas sob medida para a sua empresa.</p>
				</div>
			</div>

			<div class="row block-9">
				<div class="col-md-8">
					
					<form action="./enviarEmail.php" method="POST" class="bg-light p-4 p-md-5 contact-form">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Seu Nome" name="nome" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Seu Email" name="email" required>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Assunto" name="assunto" required>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<textarea name="mensagem" id="" cols="30" rows="7" class="form-control" placeholder="Mensagem" required></textarea>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<input type="submit" value="Enviar Mensagem" class="btn btn-primary py-3 px-5">
								</div>
							</div>
						</div>
					</form>
					
				</div>

				<div class="col-md-4 d-flex pl-md-5">
					<div class="row">
						<div class="dbox w-100 d-flex">
							<div class="icon d-flex align-items-center justify-content-center">
								<span class="fa fa-map-marker"></span>
							</div>
							<div class="text">
								<p><span>Endereço:</span> </p>
							</div>
						</div>
						<div class="dbox w-100 d-flex">
							<div class="icon d-flex align-items-center justify-content-center">
								<span class="fa fa-phone"></span>
							</div>
							<div class="text">
								<p><span>Contacto:</span> <a href="tel://1234567920">+244 </a></p>
							</div>
						</div>
						<div class="dbox w-100 d-flex">
							<div class="icon d-flex align-items-center justify-content-center">
								<span class="fa fa-paper-plane"></span>
							</div>
							<div class="text">
								<p><span>Email:</span> <a href="mailto:info@yoursite.com">intmainsolution@hotmail.com</a></p>
							</div>
						</div>
						<div class="dbox w-100 d-flex">
							<div class="icon d-flex align-items-center justify-content-center">
								<span class="fa fa-globe"></span>
							</div>
							<div class="text">
								<p><span>Website</span> <a href="./">intmain.it.ao</a></p>
							</div>
						</div>
					</div>
					<!-- <div id="map" class="map"></div> -->
				</div>
			</div>
		</div>
	</section>

	<?php include "footer.php"; ?>
	

	