<?php
require '../autoload.php';

if(utils::estaLogado()) {
    header("Location: ./");
    exit();
}

$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = $_POST['usuario'] ?? '';
    $senha    = $_POST['senha'] ?? '';
    $remember = isset($_POST['remember']);

    $login = new Login($usuario, $senha, $remember);
    $data = $login->verifica();

    if ($data['estado'] === 'ok') {
        header("Location: ./");
        exit;
    } else {
        $erro = $data['texto'];
    }
}

?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IntMain - Login</title>
    <link rel="stylesheet" href="./assets/styles_login/css/style.css">
    <script src="./assets/styles_login/js/form-utils.js"></script>
    <script src="./assets/styles_login/js/script.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>

    <div id="ftco-loader" class="fullscreen">
        <svg class="circular" width="48" height="48">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4"/>
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"/>
        </svg>
    </div>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Seja bem-vindo!</h2>
                <p>Insira os seus dados para estar conectado.</p>
            </div>

            <?php if ($erro): ?>
                <div class="alert alert-danger" style="color:#dc3545; margin-bottom:15px;">
                    <?= htmlspecialchars($erro) ?>
                </div>
            <?php endif; ?>
            
            <form action="login.php" method="post" class="login-form" id="loginForm" novalidate>
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="user" id="usuario" name="usuario" required autocomplete="usuario">
                        <label for="usuario">Utilizador</label>
                        <span class="focus-border"></span>
                    </div>
                    <span class="error-message" id="usuarioError"></span>
                </div>

                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="password" id="password" name="senha" required autocomplete="current-password">
                        <label for="password">Senha</label>
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                            <span class="bi bi-eye"></span>
                        </button>
                        <span class="focus-border"></span>
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>

                <div class="form-options">
                    <label class="remember-wrapper">
                        <input type="checkbox" id="remember" name="remember">
                        <span class="checkbox-label">
                            <span class="checkmark"></span>
                            Lembrar-me
                        </span>
                    </label>
                </div>

                <button type="submit" class="login-btn btn">
                    <span class="btn-text">Entrar</span>
                    <span class="btn-loader"></span>
                </button>
            </form>

            <div class="divider">
                <span>IntMain &copy; <?php echo date('Y'); ?> | Todos os direitos reservados</span>
            </div>

            <div class="signup-link">
                <p><a href="../">Voltar ao site</a></p>
            </div>
        </div>
        </div>
    </div>
    <script>
        // Alternar visibilidade da senha
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');

        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', function() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                this.innerHTML = isPassword ? '<span class="bi bi-eye-slash"></span>' : '<span class="bi bi-eye"></span>';
            });
        }
    </script>

    <script>
    document.getElementById('btnEntrar').addEventListener('click', function () {

        // mostra o loader
        const loader = document.getElementById('ftco-loader');
        loader.classList.add('show');

        // pequeno atraso para garantir renderização
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 300);
    });
    </script>


</body>
</html>