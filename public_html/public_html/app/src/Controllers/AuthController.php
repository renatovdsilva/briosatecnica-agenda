<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Models\User;
use PDO;

class AuthController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function showLogin(): void
    {
        View::render('auth/login', ['title' => 'Entrar']);
    }

    public function login(): void
    {
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            exit('Token CSRF inválido.');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $userModel = new User($this->pdo);
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            View::render('auth/login', [
                'title' => 'Entrar',
                'error' => 'Credenciais inválidas.',
                'old' => ['email' => $email],
            ]);
            return;
        }

        Auth::login($user);
        redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}
