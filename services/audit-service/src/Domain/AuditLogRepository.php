<?php

namespace CoreBank\Audit\Domain;

use PDO;

class AuditLogRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? 'mysql';
        $db = $_ENV['DB_DATABASE'] ?? 'corebank_audit';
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
            "CREATE TABLE IF NOT EXISTS audit_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                entity_type VARCHAR(100) NOT NULL,
                entity_id VARCHAR(100) NOT NULL,
                actor_id INT NULL,
                action VARCHAR(100) NOT NULL,
                meta_json JSON NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_entity (entity_type, entity_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save(AuditLog $log): void
    {
        if ($log->getId() === null) {
            $stmt = $this->pdo->prepare(
                "INSERT INTO audit_logs (entity_type, entity_id, actor_id, action, meta_json)
                 VALUES (:entity_type, :entity_id, :actor_id, :action, :meta_json)"
            );
            $stmt->execute([
                'entity_type' => $log->getEntityType(),
                'entity_id' => $log->getEntityId(),
                'actor_id' => $log->getActorId(),
                'action' => $log->getAction(),
                'meta_json' => $log->getMetaJson(),
            ]);
            $log->setId((int)$this->pdo->lastInsertId());
        }
    }

    public function findByEntity(string $entityType, string $entityId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM audit_logs
             WHERE entity_type = :entity_type AND entity_id = :entity_id
             ORDER BY created_at DESC"
        );
        $stmt->execute([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
        ]);

        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = $this->mapRow($row);
        }
        return $result;
    }

    private function mapRow(array $row): AuditLog
    {
        return new AuditLog(
            (int)$row['id'],
            $row['entity_type'],
            $row['entity_id'],
            $row['actor_id'] !== null ? (int)$row['actor_id'] : null,
            $row['action'],
            $row['meta_json'] ?? null
        );
    }
}

