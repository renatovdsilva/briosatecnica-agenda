<?php

declare(strict_types=1);

namespace App\Controllers;

class AgendaController
{
    public function index(): void
    {
        require __DIR__ . '/../../views/agenda/index.php';
    }
}