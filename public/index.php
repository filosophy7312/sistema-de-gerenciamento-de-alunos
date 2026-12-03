<?php

declare(strict_types=1);

use Caderno\Application\StudentService;
use Caderno\Domain\StudentNotFound;
use Caderno\Infrastructure\PdoStudentRepository;
use Caderno\Presentation\StudentController;
use Caderno\Presentation\View;

require dirname(__DIR__) . '/src/Presentation/helpers.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'Caderno\\';
    if (str_starts_with($class, $prefix)) {
        require dirname(__DIR__) . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    }
});

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

try {
    $connection = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', getenv('DB_HOST'), getenv('DB_NAME')),
        getenv('DB_USER'),
        getenv('DB_PASSWORD'),
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_FOUND_ROWS => true,
        ],
    );

    $controller = new StudentController(new StudentService(new PdoStudentRepository($connection)));
    $controller->handle($_SERVER['REQUEST_METHOD'], $_GET, $_POST);
} catch (StudentNotFound) {
    View::problem(404, 'Cadastro não encontrado', 'Este cadastro pode ter sido excluído. Volte à lista para consultar os alunos disponíveis.');
} catch (Throwable $exception) {
    error_log((string) $exception);
    View::problem(500, 'Não foi possível carregar esta página', 'Tente novamente em instantes.');
}
