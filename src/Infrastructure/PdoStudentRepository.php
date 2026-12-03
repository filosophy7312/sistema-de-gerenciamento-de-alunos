<?php

declare(strict_types=1);

namespace Caderno\Infrastructure;

use Caderno\Domain\EnrollmentAlreadyExists;
use Caderno\Domain\Student;
use Caderno\Domain\StudentNotFound;
use Caderno\Domain\StudentRepository;
use PDO;
use PDOException;

final readonly class PdoStudentRepository implements StudentRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function search(string $query, string $status): array
    {
        $sql = 'SELECT id, name, enrollment, email, class_name, status FROM students';
        $conditions = [];
        $parameters = [];

        if ($query !== '') {
            $pattern = '%' . strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
            $conditions[] = "(name LIKE ? ESCAPE '!' OR enrollment LIKE ? ESCAPE '!' OR email LIKE ? ESCAPE '!' OR class_name LIKE ? ESCAPE '!')";
            $parameters = [$pattern, $pattern, $pattern, $pattern];
        }
        if ($status !== '') {
            $conditions[] = 'status = ?';
            $parameters[] = $status;
        }
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $statement = $this->connection->prepare($sql . ' ORDER BY name, id');
        $statement->execute($parameters);

        return array_map($this->hydrate(...), $statement->fetchAll());
    }

    public function totals(): array
    {
        $row = $this->connection->query(
            "SELECT COUNT(*) AS total, COUNT(CASE WHEN status = 'active' THEN 1 END) AS active FROM students"
        )->fetch();
        $total = (int) $row['total'];
        $active = (int) $row['active'];

        return ['total' => $total, 'active' => $active, 'inactive' => $total - $active];
    }

    public function find(int $id): ?Student
    {
        $statement = $this->connection->prepare(
            'SELECT id, name, enrollment, email, class_name, status FROM students WHERE id = ?'
        );
        $statement->execute([$id]);
        $row = $statement->fetch();

        return $row === false ? null : $this->hydrate($row);
    }

    public function save(Student $student): void
    {
        $parameters = [$student->name, $student->enrollment, $student->email, $student->className, $student->status];
        $sql = 'INSERT INTO students (name, enrollment, email, class_name, status) VALUES (?, ?, ?, ?, ?)';

        if ($student->id !== null) {
            $sql = 'UPDATE students SET name = ?, enrollment = ?, email = ?, class_name = ?, status = ? WHERE id = ?';
            $parameters[] = $student->id;
        }

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute($parameters);
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new EnrollmentAlreadyExists(previous: $exception);
            }
            throw $exception;
        }

        if ($student->id !== null && $statement->rowCount() === 0) {
            throw new StudentNotFound();
        }
    }

    public function delete(int $id): bool
    {
        $statement = $this->connection->prepare('DELETE FROM students WHERE id = ?');
        $statement->execute([$id]);

        return $statement->rowCount() === 1;
    }

    private function hydrate(array $row): Student
    {
        return new Student((int) $row['id'], $row['name'], $row['enrollment'], $row['email'], $row['class_name'], $row['status']);
    }
}
