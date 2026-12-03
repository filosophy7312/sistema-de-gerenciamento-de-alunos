<?php

declare(strict_types=1);

namespace Caderno\Presentation;

use Caderno\Application\EnrollmentCapacityReached;
use Caderno\Application\InvalidStudent;
use Caderno\Application\StudentService;
use Caderno\Domain\StudentNotFound;

final readonly class StudentController
{
    private const DEFAULT_VALUES = [
        'name' => '',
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
            'new' => $this->form(self::DEFAULT_VALUES, requestKey: bin2hex(random_bytes(16))),
            'edit' => $this->edit($this->id($query)),
            'confirm' => $this->confirm($this->id($query)),
            'create' => $this->register($body),
            'update' => $this->update($body, $this->id($query)),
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

    private function form(
        array $values,
        ?int $id = null,
        array $errors = [],
        ?string $requestKey = null,
        ?string $enrollment = null,
    ): void
    {
        View::render('students/form', $id === null ? 'Novo aluno' : 'Editar aluno', [
            'values' => $values,
            'id' => $id,
            'errors' => $errors,
            'statuses' => StudentService::STATUSES,
            'token' => $this->token(),
            'requestKey' => $requestKey,
            'enrollment' => $enrollment,
        ], $errors === [] ? 200 : 422);
    }

    private function edit(int $id): void
    {
        $student = $this->students->get($id);
        $this->form([
            'name' => $student->name,
            'email' => $student->email,
            'class_name' => $student->className,
            'status' => $student->status,
        ], $id, enrollment: $student->enrollment);
    }

    private function confirm(int $id): void
    {
        View::render('students/confirm', 'Excluir cadastro', [
            'student' => $this->students->get($id),
            'token' => $this->token(),
        ]);
    }

    private function values(array $body): array
    {
        $values = [];
        foreach (array_keys(self::DEFAULT_VALUES) as $field) {
            $values[$field] = input($body, $field);
        }
        return $values;
    }

    private function register(array $body): void
    {
        $requestKey = input($body, 'request_key');
        if (!preg_match('/\A[0-9a-f]{32}\z/', $requestKey)) {
            View::problem(400, 'Formulário inválido', 'Abra um novo formulário de cadastro e tente novamente.');
            return;
        }

        $values = $this->values($body);
        try {
            $enrollment = $this->students->register($values, $requestKey);
        } catch (InvalidStudent $exception) {
            $this->form($values, errors: $exception->errors, requestKey: $requestKey);
            return;
        } catch (EnrollmentCapacityReached) {
            View::problem(409, 'Limite de matrículas atingido', 'Todos os números de matrícula deste ano já foram utilizados.');
            return;
        }

        $this->redirect('Cadastro realizado com sucesso. Matrícula ' . $enrollment . '.');
    }

    private function update(array $body, int $id): void
    {
        $student = $this->students->get($id);
        $values = $this->values($body);

        try {
            $this->students->update($student, $values);
        } catch (InvalidStudent $exception) {
            $this->form($values, $id, $exception->errors, enrollment: $student->enrollment);
            return;
        }

        $this->redirect('Alterações salvas com sucesso.');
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
