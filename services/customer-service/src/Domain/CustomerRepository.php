<?php

namespace CoreBank\Customer\Domain;

use PDO;

class CustomerRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_customer';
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
            "CREATE TABLE IF NOT EXISTS customers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                first_name VARCHAR(100) NOT NULL,
                last_name VARCHAR(100) NOT NULL,
                email VARCHAR(191) NOT NULL UNIQUE,
                phone VARCHAR(50) NOT NULL,
                bvn VARCHAR(20) NOT NULL UNIQUE,
                kyc_status VARCHAR(50) NOT NULL DEFAULT 'PENDING',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(Customer $customer): void
    {
        if ($customer->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO customers (first_name, last_name, email, phone, bvn, kyc_status)
                 VALUES (:first_name, :last_name, :email, :phone, :bvn, :kyc_status)"
            );
            $stmt->execute([
                'first_name' => $customer->getFirstName(),
                'last_name' => $customer->getLastName(),
                'email' => $customer->getEmail(),
                'phone' => $customer->getPhone(),
                'bvn' => $customer->getBvn(),
                'kyc_status' => $customer->getKycStatus(),
            ]);

            $customer->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE customers
                 SET first_name = :first_name,
                     last_name = :last_name,
                     phone = :phone,
                     kyc_status = :kyc_status
                 WHERE id = :id"
            );
            $stmt->execute([
                'first_name' => $customer->getFirstName(),
                'last_name' => $customer->getLastName(),
                'phone' => $customer->getPhone(),
                'kyc_status' => $customer->getKycStatus(),
                'id' => $customer->getId(),
            ]);
        }
    }

    public function find(int $id): ?Customer
    {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return new Customer(
            (int)$row['id'],
            $row['first_name'],
            $row['last_name'],
            $row['email'],
            $row['phone'],
            $row['bvn'],
            $row['kyc_status']
        );
    }
}

