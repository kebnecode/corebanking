<?php

namespace CoreBank\Payment\Domain;

use PDO;

class PaymentRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_payment';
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
            "CREATE TABLE IF NOT EXISTS payments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                channel VARCHAR(50) NOT NULL,
                amount DECIMAL(18,2) NOT NULL,
                currency VARCHAR(10) NOT NULL,
                status VARCHAR(50) NOT NULL,
                reference VARCHAR(64) NOT NULL UNIQUE,
                provider_reference VARCHAR(128) NULL,
                description VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(Payment $payment): void
    {
        if ($payment->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO payments (channel, amount, currency, status, reference, provider_reference, description)
                 VALUES (:channel, :amount, :currency, :status, :reference, :provider_reference, :description)"
            );
            $stmt->execute([
                'channel' => $payment->getChannel(),
                'amount' => $payment->getAmount(),
                'currency' => $payment->getCurrency(),
                'status' => $payment->getStatus(),
                'reference' => $payment->getReference(),
                'provider_reference' => $payment->getProviderReference(),
                'description' => $payment->getDescription(),
            ]);

            $payment->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE payments
                 SET status = :status,
                     provider_reference = :provider_reference
                 WHERE id = :id"
            );
            $stmt->execute([
                'status' => $payment->getStatus(),
                'provider_reference' => $payment->getProviderReference(),
                'id' => $payment->getId(),
            ]);
        }
    }

    public function findByReference(string $reference): ?Payment
    {
        $stmt = $this->pdo->prepare("SELECT * FROM payments WHERE reference = :reference LIMIT 1");
        $stmt->execute(['reference' => $reference]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return new Payment(
            (int)$row['id'],
            $row['channel'],
            (float)$row['amount'],
            $row['currency'],
            $row['status'],
            $row['reference'],
            $row['provider_reference'] ?? null,
            $row['description'] ?? null
        );
    }
}

