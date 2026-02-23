<?php

namespace CoreBank\Auth\Domain;

use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_auth';
        $user = $_ENV['DB_USERNAME'] ?? 'corebank';
        $pass = $_ENV['DB_PASSWORD'] ?? 'corebank';

        $dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        $this->ensureTable();
    }

    private function ensureTable(): void
    {
        $this->pdo->exec(
            "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(191) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                full_name VARCHAR(191) NOT NULL,
                role VARCHAR(50) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $user = new User(
            (int)$row['id'],
            $row['email'],
            $row['password_hash'],
            $row['full_name'],
            $row['role']
        );

        return $user;
    }

    public function save(User $user): void
    {
        if ($user->getId() === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO users (email, password_hash, full_name, role) 
                 VALUES (:email, :password_hash, :full_name, :role)'
            );
            $stmt->execute([
                'email' => $user->getEmail(),
                'password_hash' => $user->getPasswordHash(),
                'full_name' => $user->getFullName(),
                'role' => $user->getRole(),
            ]);

            $user->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                'UPDATE users SET full_name = :full_name, role = :role WHERE id = :id'
            );
            $stmt->execute([
                'full_name' => $user->getFullName(),
                'role' => $user->getRole(),
                'id' => $user->getId(),
            ]);
        }
    }
}

