<?php

declare(strict_types=1);

namespace Caderno\Domain;

interface StudentRepository
{
    /** @return list<Student> */
    public function search(string $query, string $status): array;

    /** @return array{total: int, active: int, inactive: int} */
    public function totals(): array;

    public function find(int $id): ?Student;

    public function create(Student $student, string $requestKey): string;

    public function update(Student $student): void;

    public function delete(int $id): bool;
}
