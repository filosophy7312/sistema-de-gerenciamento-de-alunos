-- Execute após selecionar o banco de dados. O Docker Compose faz isso na primeira inicialização.
CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    enrollment VARCHAR(24) NOT NULL,
    email VARCHAR(254) NOT NULL,
    class_name VARCHAR(60) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    CONSTRAINT uq_students_enrollment UNIQUE (enrollment)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
