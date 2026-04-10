<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acesso — Mercado Mbanza Kongo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0A6E4F; --primary-dk: #074D38;
      --accent:  #F5A623;
      --body-bg: #F4F7F5;
      --font: 'Sora', sans-serif;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: var(--font);
      background: var(--body-bg);
      min-height: 100vh;
      display: grid;
      place-items: center;
    }
    .login-wrap {
      width: 100%; max-width: 420px; padding: 24px;
    }
    .login-brand {
      text-align: center; margin-bottom: 32px;
    }
    .brand-icon-lg {
      width: 64px; height: 64px; border-radius: 18px;
      background: var(--primary); display: grid;
      place-items: center; font-size: 30px;
      margin: 0 auto 14px;
    }
    .login-brand h1 {
      font-size: 20px; font-weight: 800; color: #0D1F17;
    }
    .login-brand p {
      font-size: 13px; color: #5A7A6E; margin-top: 4px;
    }
    .login-card {
      background: #fff; border-radius: 16px;
      border: 1px solid #D4E4DC;
      box-shadow: 0 8px 40px rgba(7,79,56,.12);
      padding: 32px;
    }
    .form-label { font-size: 12.5px; font-weight: 600; color: #0D1F17; margin-bottom: 6px; }
    .form-control {
      border: 1.5px solid #D4E4DC; border-radius: 9px;
      padding: 11px 14px; font-family: var(--font);
      font-size: 13.5px; transition: all .2s;
    }
    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(10,110,79,.12);
      outline: none;
    }
    .btn-login {
      width: 100%; background: var(--primary); color: #fff;
      border: none; border-radius: 9px; padding: 13px;
      font-size: 14.5px; font-weight: 700; font-family: var(--font);
      cursor: pointer; transition: all .2s; margin-top: 8px;
    }
    .btn-login:hover { background: var(--primary-dk); }
    .alert-erro {
      background: #FDECEA; border: 1px solid #FACAC7;
      border-radius: 9px; padding: 12px 16px; font-size: 13px;
      color: #D93025; margin-bottom: 20px;
    }
    .login-footer {
      text-align: center; margin-top: 20px; font-size: 12px; color: #5A7A6E;
    }
    .input-eye { position: relative; }
    .input-eye input { padding-right: 42px; }
    .eye-btn {
      position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
      background: none; border: none; cursor: pointer; color: #5A7A6E; font-size: 16px;
      padding: 0;
    }
  </style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-brand">
      <div class="brand-icon-lg">🏪</div>
      <h1>Mercado Mbanza Kongo</h1>
      <p>Sistema de Gestão Financeira</p>
    </div>

    <?php $flash = flashGet(); if ($flash): ?>
    <div class="alert-erro">
      <i class="bi bi-exclamation-circle me-1"></i>
      <?= htmlspecialchars($flash['mensagem']) ?>
    </div>
    <?php endif; ?>

    <div class="login-card">
      <form method="POST" action="<?= BASE_URL ?>/login">
        <?= csrfInput() ?>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"
                 placeholder="utilizador@mercadomk.ao"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 required autofocus>
        </div>
        <div class="mb-3">
          <label class="form-label">Senha</label>
          <div class="input-eye">
            <input type="password" name="senha" id="senha-input"
                   class="form-control" placeholder="••••••••" required>
            <button type="button" class="eye-btn" onclick="toggleSenha()">
              <i class="bi bi-eye" id="eye-icon"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="btn-login">
          Entrar no Sistema
        </button>
      </form>
    </div>

    <div class="login-footer">
      Mercado MK v1.0 &mdash; Mbanza Kongo, Angola
    </div>
  </div>

  <script>
    function toggleSenha() {
      const input = document.getElementById('senha-input');
      const icon  = document.getElementById('eye-icon');
      if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
      } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
      }
    }
  </script>
</body>
</html>
