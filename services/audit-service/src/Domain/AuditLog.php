<?php

namespace CoreBank\Audit\Domain;

class AuditLog
{
    public function __construct(
        private ?int $id,
        private string $entityType,
        private string $entityId,
        private ?int $actorId,
        private string $action,
        private ?string $metaJson = null
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEntityType(): string
    {
        return $this->entityType;
    }

    public function getEntityId(): string
    {
        return $this->entityId;
    }

    public function getActorId(): ?int
    {
        return $this->actorId;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function getMetaJson(): ?string
    {
        return $this->metaJson;
    }
}

