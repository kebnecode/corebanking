<?php

namespace CoreBank\Account\Domain;

use PDO;

class AccountRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_account';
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
            "CREATE TABLE IF NOT EXISTS accounts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                customer_id INT NOT NULL,
                account_number VARCHAR(30) NOT NULL UNIQUE,
                type VARCHAR(50) NOT NULL,
                currency VARCHAR(10) NOT NULL,
                status VARCHAR(50) NOT NULL,
                balance DECIMAL(18,2) NOT NULL DEFAULT 0.00,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_customer_id (customer_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(Account $account): void
    {
        if ($account->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO accounts (customer_id, account_number, type, currency, status, balance)
                 VALUES (:customer_id, :account_number, :type, :currency, :status, :balance)"
            );
            $stmt->execute([
                'customer_id' => $account->getCustomerId(),
                'account_number' => $account->getAccountNumber(),
                'type' => $account->getType(),
                'currency' => $account->getCurrency(),
                'status' => $account->getStatus(),
                'balance' => $account->getBalance(),
            ]);

            $account->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE accounts
                 SET status = :status,
                     balance = :balance
                 WHERE id = :id"
            );
            $stmt->execute([
                'status' => $account->getStatus(),
                'balance' => $account->getBalance(),
                'id' => $account->getId(),
            ]);
        }
    }

    public function find(int $id): ?Account
    {
        $stmt = $this->pdo->prepare("SELECT * FROM accounts WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRow($row);
    }

    public function findByCustomerId(int $customerId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM accounts WHERE customer_id = :customer_id");
        $stmt->execute(['customer_id' => $customerId]);

        $accounts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $accounts[] = $this->mapRow($row);
        }

        return $accounts;
    }

    private function mapRow(array $row): Account
    {
        return new Account(
            (int)$row['id'],
            (int)$row['customer_id'],
            $row['account_number'],
            $row['type'],
            $row['currency'],
            $row['status'],
            (float)$row['balance']
        );
    }
}

