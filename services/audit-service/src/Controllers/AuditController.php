<?php

namespace CoreBank\Audit\Controllers;

use CoreBank\Audit\Domain\AuditLog;
use CoreBank\Audit\Domain\AuditLogRepository;
use CoreBank\Audit\Http\JsonResponse;

class AuditController
{
    private AuditLogRepository $logs;

    public function __construct()
    {
        $this->logs = new AuditLogRepository();
    }

    public function log(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        $required = ['entity_type', 'entity_id', 'action'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                (new JsonResponse(['error' => "Missing field: {$field}"], 422))->send();
                return;
            }
        }

        $actorId = isset($input['actor_id']) ? (int)$input['actor_id'] : null;
        $meta = isset($input['meta']) ? json_encode($input['meta']) : null;

        $log = new AuditLog(
            null,
            (string)$input['entity_type'],
            (string)$input['entity_id'],
            $actorId,
            (string)$input['action'],
            $meta
        );

        $this->logs->save($log);

        (new JsonResponse(['message' => 'Audit logged'], 201))->send();
    }

    public function forEntity(string $entityType, string $entityId): void
    {
        $items = $this->logs->findByEntity($entityType, $entityId);
        $data = [];
        foreach ($items as $log) {
            $data[] = [
                'id' => $log->getId(),
                'entity_type' => $log->getEntityType(),
                'entity_id' => $log->getEntityId(),
                'actor_id' => $log->getActorId(),
                'action' => $log->getAction(),
                'meta_json' => $log->getMetaJson(),
            ];
        }

        (new JsonResponse($data))->send();
    }
}

