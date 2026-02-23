<?php

namespace CoreBank\Loan\Domain;

use PDO;

class LoanRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_loan';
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
            "CREATE TABLE IF NOT EXISTS loans (
                id INT AUTO_INCREMENT PRIMARY KEY,
                customer_id INT NOT NULL,
                principal DECIMAL(18,2) NOT NULL,
                interest_rate DECIMAL(5,2) NOT NULL,
                tenor_months INT NOT NULL,
                status VARCHAR(50) NOT NULL,
                product_name VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_customer_id (customer_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(Loan $loan): void
    {
        if ($loan->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO loans (customer_id, principal, interest_rate, tenor_months, status, product_name)
                 VALUES (:customer_id, :principal, :interest_rate, :tenor_months, :status, :product_name)"
            );
            $stmt->execute([
                'customer_id' => $loan->getCustomerId(),
                'principal' => $loan->getPrincipal(),
                'interest_rate' => $loan->getInterestRate(),
                'tenor_months' => $loan->getTenorMonths(),
                'status' => $loan->getStatus(),
                'product_name' => $loan->getProductName(),
            ]);

            $loan->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE loans
                 SET status = :status
                 WHERE id = :id"
            );
            $stmt->execute([
                'status' => $loan->getStatus(),
                'id' => $loan->getId(),
            ]);
        }
    }

    public function find(int $id): ?Loan
    {
        $stmt = $this->pdo->prepare("SELECT * FROM loans WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return $this->mapRow($row);
    }

    public function findByCustomer(int $customerId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM loans WHERE customer_id = :customer_id ORDER BY created_at DESC");
        $stmt->execute(['customer_id' => $customerId]);
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->mapRow($row);
        }
        return $result;
    }

    private function mapRow(array $row): Loan
    {
        return new Loan(
            (int)$row['id'],
            (int)$row['customer_id'],
            (float)$row['principal'],
            (float)$row['interest_rate'],
            (int)$row['tenor_months'],
            $row['status'],
            $row['product_name']
        );
    }
}

