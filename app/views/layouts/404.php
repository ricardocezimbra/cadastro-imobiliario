<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>404 — Página não encontrada</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#0d0f14;color:#e8eaf0;height:100vh;display:flex;align-items:center;justify-content:center;text-align:center}
h1{font-family:'Syne',sans-serif;font-size:80px;font-weight:800;color:#4f7cff;margin-bottom:8px}
h2{font-size:22px;font-weight:600;margin-bottom:10px}
p{color:#7a8299;margin-bottom:28px}
a{display:inline-block;padding:10px 22px;background:#4f7cff;color:#fff;border-radius:8px;text-decoration:none;font-size:14px}
</style>
</head>
<body>
<div>
    <h1>404</h1>
    <h2>Página não encontrada</h2>
    <p>A rota que você tentou acessar não existe.</p>
    <a href="<?= defined('APP_URL') ? APP_URL : '/' ?>/dashboard">Voltar ao início</a>
</div>
</body>
</html>
