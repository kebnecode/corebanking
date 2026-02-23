<?php

namespace CoreBank\Investment\Domain;

use PDO;

class FixedDepositRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_investment';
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
            "CREATE TABLE IF NOT EXISTS fixed_deposits (
                id INT AUTO_INCREMENT PRIMARY KEY,
                customer_id INT NOT NULL,
                account_id INT NOT NULL,
                amount DECIMAL(18,2) NOT NULL,
                interest_rate DECIMAL(5,2) NOT NULL,
                tenor_days INT NOT NULL,
                currency VARCHAR(10) NOT NULL,
                status VARCHAR(50) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_customer_id (customer_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(FixedDeposit $fd): void
    {
        if ($fd->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO fixed_deposits (customer_id, account_id, amount, interest_rate, tenor_days, currency, status)
                 VALUES (:customer_id, :account_id, :amount, :interest_rate, :tenor_days, :currency, :status)"
            );
            $stmt->execute([
                'customer_id' => $fd->getCustomerId(),
                'account_id' => $fd->getAccountId(),
                'amount' => $fd->getAmount(),
                'interest_rate' => $fd->getInterestRate(),
                'tenor_days' => $fd->getTenorDays(),
                'currency' => $fd->getCurrency(),
                'status' => $fd->getStatus(),
            ]);

            $fd->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE fixed_deposits
                 SET status = :status
                 WHERE id = :id"
            );
            $stmt->execute([
                'status' => $fd->getStatus(),
                'id' => $fd->getId(),
            ]);
        }
    }

    public function find(int $id): ?FixedDeposit
    {
        $stmt = $this->pdo->prepare("SELECT * FROM fixed_deposits WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return $this->mapRow($row);
    }

    public function findByCustomer(int $customerId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM fixed_deposits WHERE customer_id = :customer_id");
        $stmt->execute(['customer_id' => $customerId]);

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->mapRow($row);
        }
        return $result;
    }

    private function mapRow(array $row): FixedDeposit
    {
        return new FixedDeposit(
            (int)$row['id'],
            (int)$row['customer_id'],
            (int)$row['account_id'],
            (float)$row['amount'],
            (float)$row['interest_rate'],
            (int)$row['tenor_days'],
            $row['currency'],
            $row['status']
        );
    }
}

