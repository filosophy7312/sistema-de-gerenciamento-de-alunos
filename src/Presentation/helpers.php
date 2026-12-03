<?php

declare(strict_types=1);

function input(array $data, string $key, string $default = ''): string
{
    $value = $data[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $action, ?int $id = null): string
{
    return '/?action=' . rawurlencode($action) . ($id === null ? '' : '&id=' . $id);
}

function icon(string $name): string
{
    $shape = match ($name) {
        'book' => '<path d="M5 4h13a1 1 0 0 1 1 1v15H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2m-2 14a2 2 0 0 1 2-2h13M8 8h7m-7 4h4"/>',
        'users' => '<path d="M15 20v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.9M16 4.1a4 4 0 0 1 0 7.8"/><circle cx="9" cy="8" r="4"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4 4"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'pause' => '<path d="M10 8v8m4-8v8"/><circle cx="12" cy="12" r="9"/>',
        'edit' => '<path d="m13 6 5 5M4 20l4.6-1 10-10a2.8 2.8 0 1 0-4-4l-10 10L4 20Z"/>',
        'trash' => '<path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5"/>',
        'alert' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/>',
        'filter' => '<path d="M4 7h16M7 12h10m-7 5h4"/>',
        default => '',
    };

    return '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $shape . '</svg>';
}

function initials(string $name): string
{
    $words = preg_split('/\s+/u', $name) ?: [];
    $letters = [];

    foreach (array_slice($words, 0, 2) as $word) {
        if (preg_match('/^\X/u', $word, $match)) {
            $letters[] = $match[0];
        }
    }

    return implode('', $letters);
}
