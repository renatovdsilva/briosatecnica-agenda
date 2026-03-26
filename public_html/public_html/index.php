<?php

declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();

require __DIR__ . '/app/src/Core/helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';

    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $relative = str_replace('App\\', '', $class);
    $file = __DIR__ . '/app/src/' . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Controllers\AgendaController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Core\Auth;
use App\Core\Database;

$db = new Database(config('database'));
$pdo = $db->pdo();

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

if ($path !== '/' && str_ends_with($path, '/')) {
    $path = rtrim($path, '/');
}

if ($path === '/login' && $method === 'GET') {
    (new AuthController($pdo))->showLogin();
    exit;
}

if ($path === '/login' && $method === 'POST') {
    (new AuthController($pdo))->login();
    exit;
}

if ($path === '/logout' && $method === 'POST') {
    (new AuthController($pdo))->logout();
    exit;
}

if (!Auth::check()) {
    redirect('/login');
}

if ($path === '/') {
    (new DashboardController())->index();
    exit;
}

if ($path === '/agenda' && $method === 'GET') {
    (new AgendaController())->index();
    exit;
}

if ($path === '/agenda/eventos' && $method === 'GET') {
    header('Content-Type: application/json; charset=utf-8');

    $stmt = $pdo->query(
        'SELECT id, title, start, end, status
         FROM appointments
         ORDER BY start ASC'
    );

    $rows = $stmt->fetchAll();

    $events = array_map(function (array $row): array {
        $color = '#2563eb';

        if (($row['status'] ?? '') === 'concluido') {
            $color = '#16a34a';
        } elseif (($row['status'] ?? '') === 'cancelado') {
            $color = '#dc2626';
        } elseif (($row['status'] ?? '') === 'agendado') {
            $color = '#2563eb';
        }

        return [
            'id' => $row['id'],
            'title' => $row['title'],
            'start' => $row['start'],
            'end' => $row['end'],
            'color' => $color,
        ];
    }, $rows);

    echo json_encode($events, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($path === '/agenda/criar' && $method === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $start = $_POST['start'] ?? null;
    $end = $_POST['end'] ?? null;

    if ($title === '' || empty($start)) {
        redirect('/agenda');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO appointments (title, start, end, status, created_at)
         VALUES (:title, :start, :end, :status, NOW())'
    );

    $stmt->execute([
        ':title' => $title,
        ':start' => $start,
        ':end' => $end ?: null,
        ':status' => 'agendado',
    ]);

    redirect('/agenda');
}

if ($path === '/tecnicos') {
    echo '<!DOCTYPE html>
    <html lang="pt">
    <head>
        <meta charset="UTF-8">
        <title>Técnicos</title>
        <style>
            body { font-family: Arial, sans-serif; background:#f3f4f6; padding:20px; }
            .box { background:#fff; padding:20px; border-radius:12px; }
            a { color:#0f766e; text-decoration:none; }
        </style>
    </head>
    <body>
        <div class="box">
            <h1>Técnicos</h1>
            <p>Esta área será criada no próximo passo.</p>
            <p><a href="/">← Voltar ao dashboard</a></p>
        </div>
    </body>
    </html>';
    exit;
}

if ($path === '/clientes') {
    echo '<!DOCTYPE html>
    <html lang="pt">
    <head>
        <meta charset="UTF-8">
        <title>Clientes</title>
        <style>
            body { font-family: Arial, sans-serif; background:#f3f4f6; padding:20px; }
            .box { background:#fff; padding:20px; border-radius:12px; }
            a { color:#0f766e; text-decoration:none; }
        </style>
    </head>
    <body>
        <div class="box">
            <h1>Clientes</h1>
            <p>Esta área será criada no próximo passo.</p>
            <p><a href="/">← Voltar ao dashboard</a></p>
        </div>
    </body>
    </html>';
    exit;
}

http_response_code(404);
echo '<h1>404</h1><p>Página não encontrada.</p>';