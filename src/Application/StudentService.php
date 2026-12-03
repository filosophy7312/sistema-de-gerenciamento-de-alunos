<?php

declare(strict_types=1);

namespace Caderno\Application;

use Caderno\Domain\EnrollmentAlreadyExists;
use Caderno\Domain\Student;
use Caderno\Domain\StudentNotFound;
use Caderno\Domain\StudentRepository;
use DateTimeImmutable;
use DateTimeZone;
use Random\Engine\Secure;
use Random\Randomizer;

final readonly class StudentService
{
    public const STATUSES = ['active' => 'Ativo', 'inactive' => 'Inativo'];

    public function __construct(private StudentRepository $repository)
    {
    }

    public function browse(string $query, string $status): array
    {
        return [
            'students' => $this->repository->search($query, $status),
            'totals' => $this->repository->totals(),
        ];
    }

    public function get(int $id): Student
    {
        return $this->repository->find($id) ?? throw new StudentNotFound();
    }

    public function register(array $values, string $requestKey): string
    {
        $this->validate($values);

        $year = (new DateTimeImmutable('now', new DateTimeZone('America/Sao_Paulo')))->format('Y');
        $suffixes = (new Randomizer(new Secure()))->shuffleArray(range(1, 999));

        foreach ($suffixes as $suffix) {
            $enrollment = sprintf('%s-%03d', $year, $suffix);
            $student = $this->student($values, $enrollment);
            try {
                return $this->repository->create($student, $requestKey);
            } catch (EnrollmentAlreadyExists) {
                // O banco garante a unicidade mesmo quando dois cadastros ocorrem juntos.
            }
        }

        throw new EnrollmentCapacityReached();
    }

    public function update(Student $student, array $values): void
    {
        $this->validate($values);
        $this->repository->update($this->student($values, $student->enrollment, $student->id));
    }

    private function student(array $values, string $enrollment, ?int $id = null): Student
    {
        return new Student($id, $values['name'], $enrollment, $values['email'], $values['class_name'], $values['status']);
    }

    private function validate(array $values): void
    {
        $name = $values['name'];
        $email = $values['email'];
        $className = $values['class_name'];
        $status = $values['status'];
        $errors = [];

        if (!preg_match('/\A(?=.{2,120}\z).*\p{L}.*\z/u', $name)) {
            $errors['name'] = 'Informe um nome de 2 a 120 caracteres.';
        }
        if ($email === '') {
            $errors['email'] = 'Informe o e-mail do aluno.';
        } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido, como aluno@exemplo.com.';
        }
        if (!preg_match('/\A.{1,60}\z/u', $className)) {
            $errors['class_name'] = 'Informe a turma com até 60 caracteres.';
        }
        if (!isset(self::STATUSES[$status])) {
            $errors['status'] = 'Selecione uma situação válida.';
        }
        if ($errors !== []) {
            throw new InvalidStudent($errors);
        }
    }

    public function remove(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new StudentNotFound();
        }
    }
}
