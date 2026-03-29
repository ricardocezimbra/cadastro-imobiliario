<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= APP_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0d0f14; --bg2: #13161e; --bg3: #1a1e2a;
            --border: #252a38; --accent: #4f7cff;
            --danger: #ef4444; --text: #e8eaf0; --muted: #7a8299;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrap {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }
        .brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-icon {
            width: 56px; height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, #4f7cff, #7c5cfc);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
            margin: 0 auto 14px;
        }
        .brand h1 {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 800;
        }
        .brand p { font-size: 14px; color: var(--muted); margin-top: 4px; }

        .card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 32px;
        }
        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }
        input {
            width: 100%;
            padding: 11px 14px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,124,255,.15);
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: background .15s;
        }
        .btn:hover { background: #3d6bef; }
        .alert {
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.25);
            color: var(--danger);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .alert ul { margin-left: 16px; }
        .hint {
            margin-top: 20px;
            padding: 12px 16px;
            background: var(--bg3);
            border-radius: 8px;
            font-size: 12px;
            color: var(--muted);
        }
        .hint strong { color: var(--text); }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="brand">
        <div class="brand-icon">🏠</div>
        <h1><?= APP_NAME ?></h1>
        <p>Acesse com suas credenciais</p>
    </div>

    <div class="card">
        <?php if (!empty($errors)): ?>
        <div class="alert">
            <ul>
                <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= APP_URL ?>/login">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="seu@email.com" required autofocus>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn">Entrar</button>
        </form>

        <div class="hint">
            <strong>Acesso demo:</strong><br>
            E-mail: admin@sistema.com &nbsp;·&nbsp; Senha: admin123
        </div>
    </div>
</div>
</body>
</html>
