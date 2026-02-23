<?php

namespace CoreBank\Fraud\Domain;

use PDO;

class FraudAlertRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_fraud';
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
            "CREATE TABLE IF NOT EXISTS fraud_alerts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                transaction_id INT NOT NULL,
                rule_code VARCHAR(50) NOT NULL,
                severity VARCHAR(20) NOT NULL,
                status VARCHAR(50) NOT NULL,
                reason VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_transaction_id (transaction_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(FraudAlert $alert): void
    {
        if ($alert->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO fraud_alerts (transaction_id, rule_code, severity, status, reason)
                 VALUES (:transaction_id, :rule_code, :severity, :status, :reason)"
            );
            $stmt->execute([
                'transaction_id' => $alert->getTransactionId(),
                'rule_code' => $alert->getRuleCode(),
                'severity' => $alert->getSeverity(),
                'status' => $alert->getStatus(),
                'reason' => $alert->getReason(),
            ]);
            $alert->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE fraud_alerts
                 SET status = :status
                 WHERE id = :id"
            );
            $stmt->execute([
                'status' => $alert->getStatus(),
                'id' => $alert->getId(),
            ]);
        }
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM fraud_alerts ORDER BY created_at DESC");
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->mapRow($row);
        }
        return $result;
    }

    private function mapRow(array $row): FraudAlert
    {
        return new FraudAlert(
            (int)$row['id'],
            (int)$row['transaction_id'],
            $row['rule_code'],
            $row['severity'],
            $row['status'],
            $row['reason']
        );
    }
}

