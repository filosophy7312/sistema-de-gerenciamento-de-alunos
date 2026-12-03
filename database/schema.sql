-- Execute após selecionar o banco de dados. O Docker Compose aplica este arquivo ao subir o projeto.
CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    enrollment VARCHAR(24) NOT NULL,
    email VARCHAR(254) NOT NULL,
    class_name VARCHAR(60) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    CONSTRAINT uq_students_enrollment UNIQUE (enrollment)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- A chave continua registrada após a exclusão para que um reenvio não recrie o aluno.
CREATE TABLE IF NOT EXISTS student_registrations (
    request_key CHAR(32) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
    enrollment VARCHAR(24) NOT NULL,
    CONSTRAINT uq_student_registrations_enrollment UNIQUE (enrollment)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
