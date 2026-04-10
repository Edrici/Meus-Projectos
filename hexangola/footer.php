<footer id="footer" class="footer">

    <div class="footer-newsletter">
      <div class="container">
        <div class="row justify-content-center text-center">
          <div class="col-lg-6">
            <h4>Mantenha-se Actualizado</h4>
            <p>Receba conteúdos exclusivos, novidades sobre soluções tecnológicas e actualizações da HexaNgola directamente no seu email.</p>
            <form action="#" method="post" class="php-email-form">
              <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscrever"></div>
              <div class="loading">A processar</div>
              <div class="error-message"></div>
              <div class="sent-message">Subscrição realizada com sucesso. Obrigado!</div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="./" class="d-flex align-items-center">
            <span class="sitename">HexaNgola Systems</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Benfica, Est. Lar do Patriota</p>
            <p>Luanda, Município de Belas</p>
            <p class="mt-3"><strong>Telefone:</strong> <span>+244 xxx xxx xxx</span></p>
            <p><strong>Email:</strong> <span>suporte@hexangola.com</span></p>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Links Úteis</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#hero">Início</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#about">Sobre</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Serviços</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#portfolio">Projectos</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nossos Serviços</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Desenvolvimento Web</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Desenvolvimento de Aplicações</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Gestão de Mídias Sociais</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Gestão de Projectos e Negócios</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">UX/UI Design</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12">
          <h4>Siga-nos</h4>
          <p>Acompanhe a HexaNgola Systems nas redes sociais e mantenha-se actualizado sobre as nossas soluções, projectos e novidades no mundo da tecnologia.</p>
          <div class="social-links d-flex">
            <a href="https://www.facebook.com/profile.php?id=61574700852671"><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">HexaNgola Systems</strong> <span>Todos os direitos reservados</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Projectado por <a href="#">HexaNgola Systems</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- <script src="assets/vendor/php-email-form/validate.js"></script> -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {

        const forms = document.querySelectorAll('.php-email-form');

        forms.forEach(form => {

            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                const loading = form.querySelector('.loading');
                const errorBox = form.querySelector('.error-message');
                const successBox = form.querySelector('.sent-message');

                if (loading) loading.style.display = 'block';
                if (errorBox) errorBox.style.display = 'none';
                if (successBox) successBox.style.display = 'none';

                const formData = new FormData(form);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();

                    if (loading) loading.style.display = 'none';

                    if (data.status === 'sucesso') {

                        if (successBox) {
                            successBox.innerText = data.mensagem;
                            successBox.style.display = 'block';
                        }

                        form.reset(); // limpa correctamente

                        setTimeout(() => {
                            if (successBox) successBox.style.display = 'none';
                        }, 4000);

                    } else {
                        if (errorBox) {
                            errorBox.innerText = data.mensagem;
                            errorBox.style.display = 'block';
                        }
                    }

                } catch (err) {
                    if (loading) loading.style.display = 'none';
                    if (errorBox) {
                        errorBox.innerText = "Erro inesperado. Tente novamente.";
                        errorBox.style.display = 'block';
                    }
                }
            });

        });

    });
  </script>
</body>

</html>