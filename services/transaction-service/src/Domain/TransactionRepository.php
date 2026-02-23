<?php

namespace CoreBank\Transaction\Domain;

use PDO;

class TransactionRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_transaction';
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
            "CREATE TABLE IF NOT EXISTS transactions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                from_account_id INT NULL,
                to_account_id INT NULL,
                type VARCHAR(50) NOT NULL,
                amount DECIMAL(18,2) NOT NULL,
                currency VARCHAR(10) NOT NULL,
                status VARCHAR(50) NOT NULL,
                reference VARCHAR(64) NOT NULL UNIQUE,
                description VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_from_account (from_account_id),
                INDEX idx_to_account (to_account_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(Transaction $tx): void
    {
        if ($tx->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO transactions (from_account_id, to_account_id, type, amount, currency, status, reference, description)
                 VALUES (:from_account_id, :to_account_id, :type, :amount, :currency, :status, :reference, :description)"
            );
            $stmt->execute([
                'from_account_id' => $tx->getFromAccountId(),
                'to_account_id' => $tx->getToAccountId(),
                'type' => $tx->getType(),
                'amount' => $tx->getAmount(),
                'currency' => $tx->getCurrency(),
                'status' => $tx->getStatus(),
                'reference' => $tx->getReference(),
                'description' => $tx->getDescription(),
            ]);

            $tx->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE transactions
                 SET status = :status
                 WHERE id = :id"
            );
            $stmt->execute([
                'status' => $tx->getStatus(),
                'id' => $tx->getId(),
            ]);
        }
    }

    public function find(int $id): ?Transaction
    {
        $stmt = $this->pdo->prepare("SELECT * FROM transactions WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        return $this->mapRow($row);
    }

    public function findByAccountId(int $accountId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM transactions
             WHERE from_account_id = :id OR to_account_id = :id
             ORDER BY created_at DESC"
        );
        $stmt->execute(['id' => $accountId]);

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->mapRow($row);
        }
        return $result;
    }

    private function mapRow(array $row): Transaction
    {
        return new Transaction(
            (int)$row['id'],
            $row['from_account_id'] !== null ? (int)$row['from_account_id'] : null,
            $row['to_account_id'] !== null ? (int)$row['to_account_id'] : null,
            $row['type'],
            (float)$row['amount'],
            $row['currency'],
            $row['status'],
            $row['reference'],
            $row['description'] ?? null
        );
    }
}

