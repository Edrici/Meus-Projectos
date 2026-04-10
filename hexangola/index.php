  <?php  
  $titulo = "Do código ao impacto";
  include 'head.php';
  include 'autoload.php';
  
  ?>
  <main class="main">
    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
            <h1>Melhor solução para o seu negócio</h1>
            <p>Projectamos sistemas sob medida para impulsionar o seu sucesso</p>
            <div class="d-flex">
              <a href="https://api.whatsapp.com/send?phone=+244929733653" class="btn-get-started">Contactar</a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
            <img src="assets/img/hero-img.png" class="img-fluid animated" alt="">
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- Clients Section -->
    <section id="clients" class="clients section light-background">

      <div class="container" data-aos="zoom-in">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 2,
                  "spaceBetween": 40
                },
                "480": {
                  "slidesPerView": 3,
                  "spaceBetween": 60
                },
                "640": {
                  "slidesPerView": 4,
                  "spaceBetween": 80
                },
                "992": {
                  "slidesPerView": 5,
                  "spaceBetween": 120
                },
                "1200": {
                  "slidesPerView": 6,
                  "spaceBetween": 120
                }
              }
            }
          </script>
          <div class="swiper-wrapper align-items-center">
            <div class="swiper-slide"><img src="assets/img/clients/clients-1.webp" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="assets/img/clients/clients-2.webp" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="assets/img/clients/clients-3.webp" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="assets/img/clients/clients-4.webp" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="assets/img/clients/clients-5.webp" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="assets/img/clients/clients-6.webp" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="assets/img/clients/clients-7.webp" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="assets/img/clients/clients-8.webp" class="img-fluid" alt=""></div>
          </div>
        </div>

      </div>

    </section><!-- /Clients Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Sobre Nós</h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p style="text-align: justify;">
              A HexaNgola Systems é uma empresa angolana de tecnologia dedicada ao desenvolvimento de soluções digitais inovadoras, com foco na modernização e eficiência das organizações. Atuamos na criação de sistemas web, plataformas empresariais e soluções tecnológicas personalizadas, adaptadas às necessidades reais dos nossos clientes.
            </p>
            <ul>
              <li><i class="bi bi-check2-circle"></i> <span>Abordagem personalizada para cada cliente.</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Foco em resultados.</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Qualidade e profissionalismo</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Conhecimento do contexto local</span></li>
              <li><i class="bi bi-check2-circle"></i> <span>Suporte e acompanhamento</span></li>
            </ul>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <p style="text-align: justify;">
              Acreditamos que a tecnologia deve ser um facilitador estratégico para o crescimento das instituições. Por isso, trabalhamos lado a lado com empresas, instituições académicas e organizações do sector público e privado, garantindo que cada solução desenvolvida gere valor real e impacto positivo.
            </p>
            <a href="#" class="read-more"><span>Ler Mais</span><i class="bi bi-arrow-right"></i></a>
          </div>

        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us light-background" data-builder="section">

      <div class="container-fluid">

        <div class="row gy-4">

          <div class="col-lg-6 d-flex flex-column justify-content-center order-2 order-lg-1">

            <div class="content px-xl-5" data-aos="fade-up" data-aos-delay="100">
              <h3><strong>O QUE OFERECEMOS?</strong></h3>
              <p style="text-align: justify;">
                Transformamos desafios reais em soluções digitais eficientes. Do levantamento de requisitos à entrega final, desenvolvemos sistemas robustos que se adaptam ao ritmo e às exigências do seu negócio — com tecnologia moderna, segurança e foco total em resultados.
              </p>
            </div>

            <div class="faq-container px-xl-5" data-aos="fade-up" data-aos-delay="200">

              <div class="faq-item faq-active">

                <h3><span>01</span> Soluções Digitais Personalizadas</h3>
                <div class="faq-content">
                  <p style="text-align: justify;">Não acreditamos em soluções genéricas. Cada sistema que desenvolvemos é construído à medida das necessidades reais do seu negócio — desde a arquitectura de dados até à interface final que o utilizador vai usar no dia-a-dia. O resultado é uma ferramenta que realmente encaixa no seu fluxo de trabalho.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3><span>02</span> Tecnologia Moderna e Segura</h3>
                <div class="faq-content">
                  <p style="text-align: justify;">Trabalhamos com stacks tecnológicas actuais e amplamente testadas — garantindo que o seu sistema seja rápido, escalável e protegido. Adoptamos boas práticas de desenvolvimento, código limpo e padrões de segurança que mantêm os seus dados e os dos seus clientes sempre resguardados..</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item">
                <h3><span>03</span> Foco em Resultados Mensuráveis</h3>
                <div class="faq-content">
                  <p>Cada decisão técnica que tomamos é orientada por um objectivo claro: gerar impacto real para o seu negócio. Desenvolvemos com visão estratégica — optimizando processos, reduzindo erros operacionais e criando ferramentas que aceleram o crescimento de forma sustentável.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->          
            
            </div>

          </div>

          <div class="col-lg-6 order-1 order-lg-2 why-us-img">
            <img src="assets/img/why-us.png" class="img-fluid" alt="" data-aos="zoom-in" data-aos-delay="100">
          </div>
        </div>

      </div>

    </section><!-- /Why Us Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">

          <div class="col-lg-6 d-flex align-items-center">
            <img src="assets/img/illustration/illustration-10.webp" class="img-fluid" alt="">
          </div>

          <div class="col-lg-6 pt-4 pt-lg-0 content">

            <h3>Soluções tecnológicas com base sólida e experiência prática</h3>
            <p class="fst-italic" style="text-align: justify;">
              Na HexaNgola Systems, combinamos conhecimento técnico, experiência prática e ferramentas modernas para desenvolver soluções digitais eficientes, seguras e escaláveis. A nossa abordagem é orientada à qualidade, desempenho e resultados concretos.
            </p>

            <div class="skills-content skills-animation">

              <div class="progress">
                <span class="skill"><span>Desenvolvimento Web</span> <i class="val">95%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div><!-- End Skills Item -->

              <div class="progress">
                <span class="skill"><span>Sistemas de Gestão</span> <i class="val">90%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div><!-- End Skills Item -->

              <div class="progress">
                <span class="skill"><span>Segurança e Performance</span> <i class="val">85%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div><!-- End Skills Item -->

              <div class="progress">
                <span class="skill"><span>Soluções Personalizadas</span> <i class="val">95%</i></span>
                <div class="progress-bar-wrap">
                  <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div><!-- End Skills Item -->

            </div>

          </div>
        </div>

      </div>

    </section><!-- /Skills Section -->

    <!-- Services Section -->
    <section id="services" class="services section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Nossos Serviços</h2>
        <p>Soluções tecnológicas desenvolvidas para impulsionar a eficiência, inovação e crescimento das organizações.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-code-slash icon"></i></i></div>
              <h4><a href="#" class="stretched-link">Desenvolvimento Web</a></h4>
              <p>Criação de websites e sistemas web modernos, responsivos e adaptados às necessidades do seu negócio.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-gear icon"></i></div>
              <h4><a href="#" class="stretched-link">Sistemas de Gestão</a></h4>
              <p>Desenvolvimento de plataformas para gestão eficiente de processos, dados e operações empresariais.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-lightbulb icon"></i></div>
              <h4><a href="#" class="stretched-link">Soluções Personalizadas</a></h4>
              <p>Criamos sistemas sob medida, ajustados à realidade e aos objectivos específicos de cada cliente.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-bar-chart icon"></i></div>
              <h4><a href="#" class="stretched-link">Consultoria Tecnológica</a></h4>
              <p>Apoiamos empresas na definição e implementação de estratégias para a transformação digital.</p>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->

    <!-- Work Process Section -->
    <section id="work-process" class="work-process section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Como Trabalhamos?</h2>
        <p>Seguimos um processo estruturado para garantir soluções eficientes, seguras e alinhadas às necessidades do cliente.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/steps/steps-1.webp" alt="Step 1" class="img-fluid" loading="lazy">
              </div>
              <div class="steps-content">
                <div class="steps-number">01</div>
                <h3>Análise &amp; Levantamento de Requisitos</h3>
                <p>Compreendemos as necessidades do cliente, analisamos os processos existentes e identificamos as melhores soluções tecnológicas a serem implementadas.</p>
                <div class="steps-features">
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Levantamento de requisitos</span>
                  </div>
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Análise de processos</span>
                  </div>
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Definição de solução</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/steps/steps-2.webp" alt="Step 2" class="img-fluid" loading="lazy">
              </div>
              <div class="steps-content">
                <div class="steps-number">02</div>
                <h3>Planeamento &amp; Design da Solução</h3>
                <p>Estruturamos a solução, definimos a arquitectura do sistema e desenvolvemos protótipos para garantir clareza e eficiência antes da implementação.</p>
                <div class="steps-features">
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Arquitectura do sistema</span>
                  </div>
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Design de interface (UI/UX)</span>
                  </div>
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Prototipagem</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="steps-item">
              <div class="steps-image">
                <img src="assets/img/steps/steps-3.webp" alt="Step 3" class="img-fluid" loading="lazy">
              </div>
              <div class="steps-content">
                <div class="steps-number">03</div>
                <h3>Desenvolvimento &amp; Implementação</h3>
                <p>Desenvolvemos, testamos e implementamos a solução, garantindo qualidade, segurança e desempenho em todas as etapas do processo.</p>
                <div class="steps-features">
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Desenvolvimento</span>
                  </div>
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Testes e validação</span>
                  </div>
                  <div class="feature-item">
                    <i class="bi bi-check-circle"></i>
                    <span>Implementação e suporte</span>
                  </div>
                </div>
              </div>
            </div><!-- End Steps Item -->
          </div>

        </div>

      </div>

    </section><!-- /Work Process Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section dark-background">

      <img src="assets/img/bg/bg-8.webp" alt="">

      <div class="container">

        <div class="row" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-9 text-center text-xl-start">
            <h3>Pronto para transformar o seu negócio?</h3>
            <p>Desenvolvemos soluções tecnológicas modernas e eficientes para ajudar a sua organização a crescer com segurança e inovação. Entre em contacto connosco hoje mesmo.</p>
          </div>
          <div class="col-xl-3 cta-btn-container text-center">
            <a class="cta-btn align-middle" href="https://api.whatsapp.com/send?phone=+244929733653">Fale connosco</a>
          </div>
        </div>

      </div>

    </section><!-- /Call To Action Section -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>OS NOSSOS PROJECTOS</h2>
        <p>Exploramos soluções reais desenvolvidas para responder às necessidades específicas dos nossos clientes.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">Todos</li>
          </ul><!-- End Portfolio Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <img src="assets/img/portfolio/Facilita_Simples e Eficaz.jpeg" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h4>Facilita</h4>
                <p>Sistema de Gestão Académica Inteligente e Moderno</p>
                <a href="#" title="Software 1" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="https://facilita.it.ao/" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
              <img src="assets/img/portfolio/Mwana Protect.jpeg" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h4>Mwana Protect</h4>
                <p>Sistema inteligente com integração de IA concebido para a gestão de sinistros e o combate à fraude no sector segurador</p>
                <a href="#" title="Software 2" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="#" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
              <img src="assets/img/portfolio/EM BREVE TEREMOS NOVIDADES.webp" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h4>Brevemente...</h4>
                <p>Lançamento em breve</p>
                <a href="assets/img/portfolio/portfolio-3.webp" title="Branding 1" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
              <img src="assets/img/portfolio/EM BREVE TEREMOS NOVIDADES.webp" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h4>Brevemente...</h4>
                <p>Lançamento em breve</p>
                <a href="assets/img/portfolio/portfolio-4.webp" title="App 2" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
              <img src="assets/img/portfolio/EM BREVE TEREMOS NOVIDADES.webp" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h4>Brevemente...</h4>
                <p>Lançamento em breve</p>
                <a href="assets/img/portfolio/portfolio-portrait-2.webp" title="Product 2" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->

            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
              <img src="assets/img/portfolio/EM BREVE TEREMOS NOVIDADES.webp" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h4>Brevemente...</h4>
                <p>Lançamento em breve</p>
                <a href="assets/img/portfolio/portfolio-portrait-3.webp" title="Branding 2" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
              </div>
            </div><!-- End Portfolio Item -->
  
          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Portfolio Section -->

    <!-- Team Section -->
    <section id="team" class="team section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Nossa Equipe</h2>
        <p>Profissionais dedicados, comprometidos com a excelência e o desenvolvimento de soluções tecnológicas de alto nível.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/person/Patrício Simão.jpeg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Patrício Muzubi Simão</h4>
                <span>Desenvolvedor de Software</span>
                <p><strong>HexaNgola Systems</strong></p>
                <div class="social">
                  <a href="https://www.facebook.com/muzubi"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/patricio_simao_breezy/"><i class="bi bi-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/patricio-muzubi-simao/"> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/person/Elias da Silva.jpeg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Elias M. D. Da Silva</h4>
                <span>Director Criativo & Desenvolvedor Web</span>
                <p><strong>HexaNgola Systems</strong></p>
                <div class="social">
                  <a href="https://www.facebook.com/eliasmarcosdomingosdasilva"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/eliasdasilva0208/"><i class="bi bi-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/elias-marcos-d-da-silva-01a765356/"> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/person/Edrici Sachombela.jpeg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Edrici Sérgio Sachombela</h4>
                <span>Desenvolvedor Web</span>
                <p><strong>HexaNgola Systems</strong></p>
                <div class="social">
                  <a href="https://www.facebook.com/edricisergiosachombela005"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/edrici_sergio_sachombela/"><i class="bi bi-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/edrici-sachombela-379967288/"> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/person/Mauro Contreiras.jpeg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Mauro Paulo Contreiras</h4>
                <span>Desenvolvedor Web & Gestor de Mídias Sociais</span>
                <p><strong>HexaNgola Systems</strong></p>
                <div class="social">
                  <a href="https://www.facebook.com/MauroPauloCEO"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/mauropaulocontreiras/"><i class="bi bi-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/mauro-paulo-contreiras-b15876291/"> <i class="bi bi-linkedin"></i></a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/person/Alkimir Almeida.jpeg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Alkimir Lima Almeida</h4>
                <span>Gestor de Projectos e Negócios</span>
                <p><strong>HexaNgola Systems</strong></p>
                <div class="social">
                  <a href="https://www.facebook.com/alkimirlima.almeida"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/alkymirlima/"><i class="bi bi-instagram"></i></a>
                  <a href="#"> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/person/Josué.jpeg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>Josué Fernando Wafuntuca</h4>
                <span>Gestor de Projectos e Negócios</span>
                <p><strong>HexaNgola Systems</strong></p>
                <div class="social">
                  <a href="https://www.facebook.com/Joe.FernandesJr"><i class="bi bi-facebook"></i></a>
                  <a href="https://www.instagram.com/josjoe90/"><i class="bi bi-instagram"></i></a>
                  <a href="#"> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->

        </div>

      </div>

    </section><!-- /Team Section -->
    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>O QUE DIZEM SOBRE NÓS</h2>
        <p>A satisfação dos nossos clientes é o reflexo do nosso compromisso com a excelência, inovação e entrega de soluções tecnológicas de alto nível.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/Libea.png" class="testimonial-img" alt="">
                <h3>Instituto Técnico de Administração, Gestão e Serviços Lionídio & Beatriz "ITAGS-LIBEA"</h3>
                <h4>Instituição Académica</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>O sistema FACILITA melhorou significativamente a gestão académica da nossa instituição. O lançamento de notas e a geração de mini-pautas tornaram-se processos rápidos, organizados e eficientes. Uma solução prática e profissional</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <!-- <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/person-f-5.webp" class="testimonial-img" alt="">
                <h3>Sara Wilsson</h3>
                <h4>Designer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>End testimonial item -->

            <!-- <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/person-f-12.webp" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Store Owner</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>End testimonial item -->

            <!-- <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/person-m-12.webp" class="testimonial-img" alt="">
                <h3>Matt Brandon</h3>
                <h4>Freelancer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>End testimonial item -->

            <!-- <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/person/person-m-13.webp" class="testimonial-img" alt="">
                <h3>John Larson</h3>
                <h4>Entrepreneur</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Faq 2 Section -->
    <section id="faq-2" class="faq-2 section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Perguntas Frequentes</h2>
        <p>Encontre respostas claras às principais dúvidas sobre os serviços e funcionamento da HexaNgola.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-10">

            <div class="faq-container">

              <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="200">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>O que a HexaNgola Systems oferece?</h3>
                <div class="faq-content">
                  <p>A HexaNgola é uma empresa de tecnologia especializada no desenvolvimento de soluções digitais, incluindo websites, sistemas de gestão e plataformas personalizadas, adaptadas às necessidades de cada organização.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>Os sistemas são personalizados?</h3>
                <div class="faq-content">
                  <p>Sim. Todas as soluções desenvolvidas pela HexaNgola Systems são ajustadas às necessidades específicas de cada cliente, garantindo maior eficiência e melhor adaptação aos seus processos.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>Como posso iniciar um projecto com a HexaNgola Systems?</h3>
                <div class="faq-content">
                  <p>O processo é simples. Basta entrar em contacto connosco através do website usando o <strong>formulário de contacto</strong> ou pelo WhatsApp clicando em <strong>Contactar</strong>. A nossa equipa analisará as suas necessidades e apresentará a melhor solução de forma rápida e profissional.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>Quanto tempo leva o desenvolvimento de um projecto?</h3>
                <div class="faq-content">
                  <p>O tempo varia conforme a complexidade do projecto. Após análise dos requisitos, apresentamos um prazo realista e bem definido, garantindo transparência e cumprimento.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>A HexaNgola Systems oferece suporte após a entrega?</h3>
                <div class="faq-content">
                  <p>Sim. Garantimos suporte técnico e acompanhamento contínuo, assegurando o bom funcionamento e evolução das soluções implementadas.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div>

        </div>

      </div>


    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Fale connosco</h2>
        <p>Tem um projecto em mente? A HexaNgola está pronta para transformar a sua ideia em uma solução tecnológica eficiente e inovadora.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Endereço</h3>
                  <p>Angola / Luanda, Est. Lar do Patriota</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Contacto</h3>
                  <p>+244 xxx xxx xxx / xxx xxx xxx</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Nosso E-mail</h3>
                  <p>suporte@hexangola.com</p>
                </div>
              </div><!-- End Info Item -->

              <iframe src="https://www.google.com/maps/search/Intituto+T%C3%A9cnico+de+Administra%C3%A7%C3%A3o,+Gest%C3%A3o+e+Servi%C3%A7os+Lion%C3%ADdio+%26+Beatriz/@-8.9304703,13.1633013,20.58z?hl=en&entry=ttu&g_ep=EgoyMDI2MDQwNy4wIKXMDSoASAFQAw%3D%3D" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

          <div class="col-lg-7">
            <form action="enviarEmail.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Nome</label>
                  <input type="text" name="nome" id="name-field" class="form-control" required="">
                </div>

                <div class="col-md-6">
                  <label for="email-field" class="pb-2">E-mail</label>
                  <input type="email" class="form-control" name="email" id="email-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="subject-field" class="pb-2">Assunto</label>
                  <input type="text" class="form-control" name="assunto" id="subject-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="message-field" class="pb-2">Mensagem</label>
                  <textarea class="form-control" name="mensagem" rows="10" id="message-field" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Processando</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Sua mensagem foi enviada. Obrigado!</div>

                  <button type="submit">Enviar Mensagem</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <!-- End #main -->

  <?php include 'footer.php'; ?>

  