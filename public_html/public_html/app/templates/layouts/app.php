<!doctype html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Agenda') ?></title>
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f3f5f7;color:#1f2937}
        .wrap{display:flex;min-height:100vh}
        .sidebar{width:240px;background:#1f2937;color:#fff;padding:24px}
        .sidebar h1{font-size:22px;margin:0 0 24px}
        .sidebar a{display:block;color:#e5e7eb;text-decoration:none;padding:10px 0}
        .content{flex:1;padding:32px}
        .card{background:#fff;border-radius:12px;padding:24px;box-shadow:0 4px 18px rgba(0,0,0,.06)}
        .btn{display:inline-block;background:#0f766e;color:#fff;padding:10px 16px;border:none;border-radius:8px;text-decoration:none;cursor:pointer}
        .btn-secondary{background:#6b7280}
        input{width:100%;padding:12px;border:1px solid #d1d5db;border-radius:8px;margin-top:6px}
        label{display:block;margin-bottom:16px}
        .error{background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:16px}
        .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
        form.inline{display:inline}
    </style>
</head>
<body>
<div class="wrap">
    <?php if (\App\Core\Auth::check()): ?>
        <aside class="sidebar">
            <h1><?= e(config('app')['name']) ?></h1>
            <a href="/">Dashboard</a>
            <a href="#">Agenda</a>
            <a href="#">Técnicos</a>
            <a href="#">Clientes</a>
            <form class="inline" method="post" action="/logout">
                <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                <button class="btn btn-secondary" type="submit">Sair</button>
            </form>
        </aside>
    <?php endif; ?>
    <main class="content">
        <?= $content ?>
    </main>
</div>
</body>
</html>
