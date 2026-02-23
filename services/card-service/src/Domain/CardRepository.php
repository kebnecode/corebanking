<?php

namespace CoreBank\Card\Domain;

use PDO;

class CardRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_card';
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
            "CREATE TABLE IF NOT EXISTS cards (
                id INT AUTO_INCREMENT PRIMARY KEY,
                customer_id INT NOT NULL,
                account_id INT NOT NULL,
                masked_pan VARCHAR(32) NOT NULL,
                expiry VARCHAR(7) NOT NULL,
                status VARCHAR(50) NOT NULL,
                daily_limit DECIMAL(18,2) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_customer_id (customer_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(Card $card): void
    {
        if ($card->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO cards (customer_id, account_id, masked_pan, expiry, status, daily_limit)
                 VALUES (:customer_id, :account_id, :masked_pan, :expiry, :status, :daily_limit)"
            );
            $stmt->execute([
                'customer_id' => $card->getCustomerId(),
                'account_id' => $card->getAccountId(),
                'masked_pan' => $card->getMaskedPan(),
                'expiry' => $card->getExpiry(),
                'status' => $card->getStatus(),
                'daily_limit' => $card->getDailyLimit(),
            ]);

            $card->setId((int)$this->pdo->lastInsertId());
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE cards
                 SET status = :status
                 WHERE id = :id"
            );
            $stmt->execute([
                'status' => $card->getStatus(),
                'id' => $card->getId(),
            ]);
        }
    }

    public function find(int $id): ?Card
    {
        $stmt = $this->pdo->prepare("SELECT * FROM cards WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return $this->mapRow($row);
    }

    public function findByCustomer(int $customerId): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM cards WHERE customer_id = :customer_id");
        $stmt->execute(['customer_id' => $customerId]);
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->mapRow($row);
        }
        return $result;
    }

    private function mapRow(array $row): Card
    {
        return new Card(
            (int)$row['id'],
            (int)$row['customer_id'],
            (int)$row['account_id'],
            $row['masked_pan'],
            $row['expiry'],
            $row['status'],
            $row['daily_limit'] !== null ? (float)$row['daily_limit'] : null
        );
    }
}

