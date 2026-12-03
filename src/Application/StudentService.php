<?php

declare(strict_types=1);

namespace Caderno\Application;

use Caderno\Domain\EnrollmentAlreadyExists;
use Caderno\Domain\Student;
use Caderno\Domain\StudentNotFound;
use Caderno\Domain\StudentRepository;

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

    public function save(array $values, ?int $id): void
    {
        $name = $values['name'];
        $enrollment = $values['enrollment'];
        $email = $values['email'];
        $className = $values['class_name'];
        $status = $values['status'];
        $errors = [];

        if (!preg_match('/\A(?=.{2,120}\z).*\p{L}.*\z/u', $name)) {
            $errors['name'] = 'Informe um nome de 2 a 120 caracteres.';
        }
        if (!preg_match('/\A[A-Za-z0-9-]{3,24}\z/', $enrollment)) {
            $errors['enrollment'] = 'Use de 3 a 24 letras, números ou hífens.';
        }
        if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Informe um e-mail válido.';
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

        $student = new Student($id, $name, strtoupper($enrollment), $email, $className, $status);

        try {
            $this->repository->save($student);
        } catch (EnrollmentAlreadyExists) {
            throw new InvalidStudent(['enrollment' => 'Esta matrícula já está vinculada a outro cadastro.']);
        }
    }

    public function remove(int $id): void
    {
        if (!$this->repository->delete($id)) {
            throw new StudentNotFound();
        }
    }
}
