<?php

declare(strict_types=1);

namespace Caderno\Domain;

final readonly class Student
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $enrollment,
        public string $email,
        public string $className,
        public string $status,
    ) {
    }
}
