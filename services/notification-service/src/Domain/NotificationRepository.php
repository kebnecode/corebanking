<?php

namespace CoreBank\Notification\Domain;

use PDO;

class NotificationRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_notification';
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
            "CREATE TABLE IF NOT EXISTS notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                channel VARCHAR(50) NOT NULL,
                recipient VARCHAR(191) NOT NULL,
                message TEXT NOT NULL,
                status VARCHAR(50) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(Notification $notification): void
    {
        if ($notification->getId() === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO notifications (channel, recipient, message, status)
                 VALUES (:channel, :recipient, :message, :status)'
            );
            $stmt->execute([
                'channel' => $notification->getChannel(),
                'recipient' => $notification->getRecipient(),
                'message' => $notification->getMessage(),
                'status' => $notification->getStatus(),
            ]);

            $notification->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                'UPDATE notifications SET status = :status WHERE id = :id'
            );
            $stmt->execute([
                'status' => $notification->getStatus(),
                'id' => $notification->getId(),
            ]);
        }
    }
}

