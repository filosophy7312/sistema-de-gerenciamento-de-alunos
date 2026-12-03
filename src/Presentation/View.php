<?php

declare(strict_types=1);

namespace Caderno\Presentation;

final class View
{
    public static function render(string $template, string $title, array $data = [], int $httpStatus = 200): void
    {
        http_response_code($httpStatus);

        extract($data, EXTR_SKIP);
        require __DIR__ . '/views/layout.php';
    }

    public static function problem(int $status, string $title, string $description): void
    {
        self::render('problem', $title, ['description' => $description], $status);
    }
}
