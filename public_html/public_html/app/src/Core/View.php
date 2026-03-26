<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $template, array $data = [], string $layout = 'layouts/app'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require view_path($template . '.php');
        $content = ob_get_clean();
        require view_path($layout . '.php');
    }
}
