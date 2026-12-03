<?php

declare(strict_types=1);

namespace Caderno\Presentation;

use Caderno\Application\InvalidStudent;
use Caderno\Application\StudentService;
use Caderno\Domain\StudentNotFound;

final readonly class StudentController
{
    private const DEFAULT_VALUES = [
        'name' => '',
        'enrollment' => '',
        'email' => '',
        'class_name' => '',
        'status' => 'active',
    ];

    public function __construct(private StudentService $students)
    {
    }

    public function handle(string $method, array $query, array $body): void
    {
        $action = input($query, 'action', 'list');
        $mutations = ['create', 'update', 'delete'];
        $reads = ['list', 'new', 'edit', 'confirm'];
        $isMutation = in_array($action, $mutations, true);

        if (!$isMutation && !in_array($action, $reads, true)) {
            View::problem(404, 'Página não encontrada', 'Volte à lista para continuar.');
            return;
        }
        if (!$this->allow($method, $isMutation ? 'POST' : 'GET')) {
            return;
        }
        if ($isMutation && !$this->validToken($body)) {
            return;
        }

        match ($action) {
            'list' => $this->index($query),
            'new' => $this->form(self::DEFAULT_VALUES),
            'edit' => $this->edit($this->id($query)),
            'confirm' => $this->confirm($this->id($query)),
            'create' => $this->save($body),
            'update' => $this->save($body, $this->id($query)),
            'delete' => $this->delete($this->id($query)),
        };
    }

    private function index(array $query): void
    {
        $search = input($query, 'q');
        $search = preg_match('/\A.{0,120}\z/u', $search) ? $search : '';
        $status = input($query, 'status');
        $status = isset(StudentService::STATUSES[$status]) ? $status : '';
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        View::render('students/list', 'Alunos', [
            ...$this->students->browse($search, $status),
            'search' => $search,
            'status' => $status,
            'statuses' => StudentService::STATUSES,
            'flash' => $flash,
        ]);
    }

    private function form(array $values, ?int $id = null, array $errors = []): void
    {
        View::render('students/form', $id === null ? 'Novo aluno' : 'Editar aluno', [
            'values' => $values,
            'id' => $id,
            'errors' => $errors,
            'statuses' => StudentService::STATUSES,
            'token' => $this->token(),
        ], $errors === [] ? 200 : 422);
    }

    private function edit(int $id): void
    {
        $student = $this->students->get($id);
        $this->form([
            'name' => $student->name,
            'enrollment' => $student->enrollment,
            'email' => $student->email,
            'class_name' => $student->className,
            'status' => $student->status,
        ], $id);
    }

    private function confirm(int $id): void
    {
        View::render('students/confirm', 'Excluir cadastro', [
            'student' => $this->students->get($id),
            'token' => $this->token(),
        ]);
    }

    private function save(array $body, ?int $id = null): void
    {
        $values = [];
        foreach (array_keys(self::DEFAULT_VALUES) as $field) {
            $values[$field] = input($body, $field);
        }

        try {
            $this->students->save($values, $id);
        } catch (InvalidStudent $exception) {
            $this->form($values, $id, $exception->errors);
            return;
        }

        $this->redirect($id === null ? 'Cadastro realizado com sucesso.' : 'Alterações salvas com sucesso.');
    }

    private function delete(int $id): void
    {
        $this->students->remove($id);
        $this->redirect('Cadastro excluído com sucesso.');
    }

    private function redirect(string $message): void
    {
        $_SESSION['flash'] = $message;
        header('Location: /', true, 303);
    }

    private function id(array $query): int
    {
        $id = filter_var(input($query, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id === false ? throw new StudentNotFound() : $id;
    }

    private function allow(string $actual, string $expected): bool
    {
        if ($actual === $expected) {
            return true;
        }

        header('Allow: ' . $expected);
        View::problem(405, 'Ação indisponível', 'Volte à lista para continuar.');
        return false;
    }

    private function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    private function validToken(array $body): bool
    {
        if (hash_equals($this->token(), input($body, 'csrf'))) {
            return true;
        }

        View::problem(403, 'Sessão expirada', 'Abra o formulário novamente e tente salvar ou excluir o cadastro.');
        return false;
    }
}
