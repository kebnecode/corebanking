<?php

namespace CoreBank\Admin\Domain;

use PDO;

class AdminUserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_admin';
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
            "CREATE TABLE IF NOT EXISTS admin_users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(191) NOT NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                full_name VARCHAR(191) NOT NULL,
                role VARCHAR(50) NOT NULL,
                status VARCHAR(50) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(AdminUser $user): void
    {
        if ($user->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO admin_users (email, password_hash, full_name, role, status)
                 VALUES (:email, :password_hash, :full_name, :role, :status)"
            );
            $stmt->execute([
                'email' => $user->getEmail(),
                'password_hash' => $user->getPasswordHash(),
                'full_name' => $user->getFullName(),
                'role' => $user->getRole(),
                'status' => $user->getStatus(),
            ]);
            $user->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE admin_users
                 SET role = :role, status = :status
                 WHERE id = :id"
            );
            $stmt->execute([
                'role' => $user->getRole(),
                'status' => $user->getStatus(),
                'id' => $user->getId(),
            ]);
        }
    }

    public function find(int $id): ?AdminUser
    {
        $stmt = $this->pdo->prepare("SELECT * FROM admin_users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        return $this->mapRow($row);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM admin_users ORDER BY created_at DESC");
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->mapRow($row);
        }
        return $result;
    }

    private function mapRow(array $row): AdminUser
    {
        return new AdminUser(
            (int)$row['id'],
            $row['email'],
            $row['password_hash'],
            $row['full_name'],
            $row['role'],
            $row['status']
        );
    }
}

