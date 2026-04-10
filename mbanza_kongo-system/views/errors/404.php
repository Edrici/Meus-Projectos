<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Página não encontrada</title>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family:'Sora',sans-serif; background:#F4F7F5; display:grid; place-items:center; min-height:100vh; margin:0; }
    .wrap { text-align:center; padding:40px; }
    .code { font-size:80px; font-weight:800; color:#D4E4DC; line-height:1; }
    h1   { font-size:22px; font-weight:700; margin-top:12px; color:#0D1F17; }
    p    { color:#5A7A6E; font-size:14px; margin:10px 0 24px; }
    a    { background:#0A6E4F; color:#fff; padding:11px 22px; border-radius:9px; text-decoration:none; font-weight:600; font-size:14px; }
    a:hover { background:#074D38; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="code">404</div>
    <h1>Página não encontrada</h1>
    <p>A página que procura não existe ou foi movida.</p>
    <a href="<?= BASE_URL ?>/dashboard">← Voltar ao Dashboard</a>
  </div>
</body>
</html>
